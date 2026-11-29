import domReady from '@wordpress/dom-ready';
import './blocks/recipe.js';

domReady(() => {
    const { registerBlockType } = wp.blocks;
    const { useBlockProps }     = wp.blockEditor;
    const { createElement: el } = wp.element;

    /**
     * Block : nutritiono/disclaimer
     * Rendu côté serveur — le JS gère uniquement l'aperçu éditeur.
     */
    registerBlockType('nutritiono/disclaimer', {
        edit() {
            const blockProps = useBlockProps({
                style: {
                    display: 'flex',
                    gap: '1rem',
                    padding: '1.25rem',
                    borderRadius: '0.75rem',
                    border: '1px solid #fde68a',
                    background: '#fffbeb',
                },
            });

            return el(
                'div', blockProps,
                el('span', { style: { fontSize: '1.25rem' } }, '⚠️'),
                el('div', null,
                    el('p', {
                        style: { margin: '0 0 0.25rem', fontWeight: '600', fontSize: '0.875rem', color: '#92400e' },
                    }, 'Avertissement'),
                    el('p', {
                        style: { margin: 0, fontSize: '0.875rem', color: '#b45309', lineHeight: '1.5' },
                    }, 'Je ne suis pas un professionnel de santé diplômé. Les conseils partagés sont à titre informatif uniquement.')
                )
            );
        },

        save() {
            return null; // Dynamic block — rendu PHP
        },
    });

    /**
     * Block : nutritiono/sommaire
     * Rendu côté serveur — le JS gère uniquement l'aperçu éditeur.
     */
    registerBlockType('nutritiono/sommaire', {
        edit() {
            const blockProps = useBlockProps({
                style: {
                    padding: '1.25rem',
                    border: '1px dashed #d1d5db',
                    borderRadius: '0.75rem',
                    background: '#f9fafb',
                },
            });

            return el(
                'div', blockProps,
                el('p', {
                    style: { margin: 0, fontSize: '0.875rem', color: '#6b7280' },
                }, '📋 Sommaire — généré automatiquement depuis les titres H2, H3, H4')
            );
        },

        save() {
            return null; // Dynamic block — rendu PHP
        },
    });
});
