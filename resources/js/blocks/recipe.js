/**
 * Recipe blocks — editor UI (category « Recette »).
 *
 * Dynamic blocks: attributes come from resources/blocks/recipe-* /block.json,
 * the front-end is rendered in PHP (app/Blocks/Recipe + views/blocks/recipe).
 * Here we only build the editing interface shown in the editor canvas.
 */
import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps } from '@wordpress/block-editor';
import { Button, SelectControl, TextControl } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { createElement as el, useState } from '@wordpress/element';

/* ------------------------------------------------------------------ */
/* Helpers                                                             */
/* ------------------------------------------------------------------ */

/** Same output as App\Support\Duration::format() — « 45 min », « 1 h 30 ». */
const formatDuration = (minutes) => {
    if (!minutes || minutes <= 0) return '';
    const h = Math.floor(minutes / 60);
    const m = minutes % 60;
    if (!h) return `${m} min`;
    return m ? `${h} h ${String(m).padStart(2, '0')}` : `${h} h`;
};

const toMinutes = (value) => Math.max(0, parseInt(value, 10) || 0);

const field = { __nextHasNoMarginBottom: true, __next40pxDefaultSize: true };

/** Card wrapper shared by all recipe blocks in the editor. */
const Card = ({ title, icon, children, aside }) =>
    el('div', { className: 'not-prose rounded-2xl border border-black/10 bg-white p-5 font-sans' },
        el('div', { className: 'mb-4 flex flex-wrap items-center justify-between gap-3' },
            el('p', { className: 'm-0 flex items-center gap-2 font-display text-lg font-semibold text-black' },
                el('span', { 'aria-hidden': true }, icon), title),
            aside || null,
        ),
        children,
    );

/**
 * Editable list of rows (ingredients, utensils).
 * `columns` describes the text inputs of a row; Enter in the last input adds a row.
 */
const RowsEditor = ({ items, setItems, columns, empty, addLabel }) => {
    const [focusIndex, setFocusIndex] = useState(null);

    const update = (index, key, value) =>
        setItems(items.map((item, i) => (i === index ? { ...item, [key]: value } : item)));

    const insert = (index) => {
        const blank = Object.fromEntries(columns.map((c) => [c.key, '']));
        setItems([...items.slice(0, index), blank, ...items.slice(index)]);
        setFocusIndex(index);
    };

    const remove = (index) => setItems(items.filter((_, i) => i !== index));

    const move = (index, delta) => {
        const target = index + delta;
        if (target < 0 || target >= items.length) return;
        const next = [...items];
        [next[index], next[target]] = [next[target], next[index]];
        setItems(next);
    };

    return el('div', null,
        items.length === 0 && el('p', { className: 'm-0 mb-3 text-sm text-black/50' }, empty),

        items.map((item, index) =>
            el('div', { key: index, className: 'mb-2 flex items-end gap-2' },
                columns.map((column, c) =>
                    el('div', { key: column.key, className: column.className },
                        el(TextControl, {
                            ...field,
                            label: column.label,
                            hideLabelFromVision: index > 0,
                            placeholder: column.placeholder,
                            value: item[column.key] || '',
                            autoFocus: c === 0 && focusIndex === index,
                            onChange: (value) => update(index, column.key, value),
                            onKeyDown: (event) => {
                                if (event.key === 'Enter' && c === columns.length - 1) {
                                    event.preventDefault();
                                    insert(index + 1);
                                }
                            },
                        }),
                    ),
                ),
                el(Button, { icon: 'arrow-up-alt2', label: 'Monter', size: 'compact', disabled: index === 0, onClick: () => move(index, -1) }),
                el(Button, { icon: 'arrow-down-alt2', label: 'Descendre', size: 'compact', disabled: index === items.length - 1, onClick: () => move(index, 1) }),
                el(Button, { icon: 'trash', label: 'Supprimer', size: 'compact', isDestructive: true, onClick: () => remove(index) }),
            ),
        ),

        el(Button, { variant: 'secondary', icon: 'plus', className: 'mt-2', onClick: () => insert(items.length) }, addLabel),
    );
};

/* ------------------------------------------------------------------ */
/* Résumé : temps total, difficulté, budget                            */
/* ------------------------------------------------------------------ */

/** Total of the « Temps » block of the post being edited (0 if none). */
const useTimesTotal = () =>
    useSelect((select) => {
        const find = (blocks) => {
            for (const block of blocks) {
                if (block.name === 'nutritiono/recipe-times') return block;
                const inner = find(block.innerBlocks || []);
                if (inner) return inner;
            }
            return null;
        };
        const block = find(select('core/block-editor').getBlocks());
        if (!block) return 0;
        const { prepTime = 0, restTime = 0, cookTime = 0 } = block.attributes;
        return prepTime + restTime + cookTime;
    }, []);

registerBlockType('nutritiono/recipe-summary', {
    edit({ attributes, setAttributes }) {
        const { totalTime, difficulty, budget } = attributes;
        const autoTotal = useTimesTotal();

        return el('div', useBlockProps(),
            el(Card, { title: 'Résumé de la recette', icon: '⏱️' },
                el('div', { className: 'grid gap-4 sm:grid-cols-3' },
                    el(TextControl, {
                        ...field,
                        type: 'number',
                        min: 0,
                        label: 'Temps total (min)',
                        value: totalTime || '',
                        placeholder: autoTotal ? String(autoTotal) : 'Ex. 45',
                        help: totalTime
                            ? formatDuration(totalTime)
                            : autoTotal
                              ? `Automatique : ${formatDuration(autoTotal)} (bloc Temps)`
                              : 'Laisser vide pour le calculer depuis le bloc Temps',
                        onChange: (value) => setAttributes({ totalTime: toMinutes(value) }),
                    }),
                    el(SelectControl, {
                        ...field,
                        label: 'Difficulté',
                        value: difficulty,
                        options: [
                            { value: 'tres-facile', label: 'Très facile' },
                            { value: 'facile', label: 'Facile' },
                            { value: 'moyen', label: 'Niveau moyen' },
                            { value: 'difficile', label: 'Difficile' },
                        ],
                        onChange: (value) => setAttributes({ difficulty: value }),
                    }),
                    el(SelectControl, {
                        ...field,
                        label: 'Budget',
                        value: budget,
                        options: [
                            { value: 'bon-marche', label: 'Bon marché (€)' },
                            { value: 'moyen', label: 'Coût moyen (€€)' },
                            { value: 'assez-cher', label: 'Assez cher (€€€)' },
                        ],
                        onChange: (value) => setAttributes({ budget: value }),
                    }),
                ),
            ),
        );
    },
    save: () => null,
});

/* ------------------------------------------------------------------ */
/* Ingrédients                                                         */
/* ------------------------------------------------------------------ */

registerBlockType('nutritiono/recipe-ingredients', {
    edit({ attributes, setAttributes }) {
        const { servings, servingsLabel, items } = attributes;

        return el('div', useBlockProps(),
            el(Card, {
                title: 'Ingrédients',
                icon: '🥕',
                aside: el('div', { className: 'flex items-end gap-2' },
                    el('div', { className: 'w-20' },
                        el(TextControl, {
                            ...field,
                            type: 'number',
                            min: 1,
                            label: 'Pour',
                            value: servings,
                            onChange: (value) => setAttributes({ servings: Math.max(1, toMinutes(value)) }),
                        }),
                    ),
                    el('div', { className: 'w-32' },
                        el(TextControl, {
                            ...field,
                            label: 'Unité',
                            hideLabelFromVision: true,
                            value: servingsLabel,
                            placeholder: 'personnes',
                            onChange: (value) => setAttributes({ servingsLabel: value }),
                        }),
                    ),
                ),
            },
                el(RowsEditor, {
                    items,
                    setItems: (next) => setAttributes({ items: next }),
                    empty: 'Aucun ingrédient. Quantité en chiffres (200, 1,5, 1/2) pour qu’elle s’adapte au nombre de personnes.',
                    addLabel: 'Ajouter un ingrédient',
                    columns: [
                        { key: 'quantity', label: 'Quantité', placeholder: '200', className: 'w-20 shrink-0' },
                        { key: 'unit', label: 'Unité', placeholder: 'g', className: 'w-24 shrink-0' },
                        { key: 'name', label: 'Ingrédient', placeholder: 'farine de blé', className: 'flex-1' },
                    ],
                }),
            ),
        );
    },
    save: () => null,
});

/* ------------------------------------------------------------------ */
/* Ustensiles                                                          */
/* ------------------------------------------------------------------ */

registerBlockType('nutritiono/recipe-utensils', {
    edit({ attributes, setAttributes }) {
        return el('div', useBlockProps(),
            el(Card, { title: 'Ustensiles', icon: '🍳' },
                el(RowsEditor, {
                    items: attributes.items,
                    setItems: (next) => setAttributes({ items: next }),
                    empty: 'Aucun ustensile pour le moment.',
                    addLabel: 'Ajouter un ustensile',
                    columns: [
                        { key: 'name', label: 'Ustensile', placeholder: 'Saladier', className: 'flex-1' },
                    ],
                }),
            ),
        );
    },
    save: () => null,
});

/* ------------------------------------------------------------------ */
/* Temps : préparation, repos, cuisson                                 */
/* ------------------------------------------------------------------ */

registerBlockType('nutritiono/recipe-times', {
    edit({ attributes, setAttributes }) {
        const { prepTime, restTime, cookTime } = attributes;
        const total = prepTime + restTime + cookTime;

        const input = (key, label, value) =>
            el(TextControl, {
                ...field,
                type: 'number',
                min: 0,
                label,
                value: value || '',
                placeholder: '0',
                help: formatDuration(value) || ' ',
                onChange: (next) => setAttributes({ [key]: toMinutes(next) }),
            });

        return el('div', useBlockProps(),
            el(Card, {
                title: 'Temps de la recette',
                icon: '⏲️',
                aside: el('p', { className: 'm-0 text-sm text-black/60' },
                    'Total : ', el('strong', { className: 'text-black' }, formatDuration(total) || '–')),
            },
                el('div', { className: 'grid gap-4 sm:grid-cols-3' },
                    input('prepTime', 'Préparation (min)', prepTime),
                    input('restTime', 'Repos (min)', restTime),
                    input('cookTime', 'Cuisson (min)', cookTime),
                ),
            ),
        );
    },
    save: () => null,
});
