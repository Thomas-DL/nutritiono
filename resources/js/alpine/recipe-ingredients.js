/**
 * Alpine component of the « Ingrédients » recipe block
 * (resources/views/blocks/recipe/ingredients.blade.php).
 *
 * Kept out of the HTML on purpose: WordPress content filters choke on
 * "<" / ">" inside attributes, which would break the block markup.
 */
export default (base) => ({
    base,
    servings: base,
    min: 1,
    max: 50,

    get canDecrease() {
        return this.servings > this.min;
    },

    get canIncrease() {
        return this.servings < this.max;
    },

    decrease() {
        if (this.canDecrease) this.servings--;
    },

    increase() {
        if (this.canIncrease) this.servings++;
    },

    /** Scaled quantity, or the original text when the servings are unchanged. */
    qty(amount, original) {
        if (this.servings === this.base) return original;
        const value = (amount * this.servings) / this.base;
        const digits = value < 1 ? 2 : value < 10 ? 1 : 0;
        return value.toLocaleString('fr-FR', { maximumFractionDigits: digits });
    },
});
