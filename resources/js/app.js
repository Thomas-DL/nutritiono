import.meta.glob(['../images/**', '../fonts/**']);

import Alpine from 'alpinejs';
import recipeIngredients from './alpine/recipe-ingredients.js';

window.Alpine = Alpine;

Alpine.data('recipeIngredients', recipeIngredients);

Alpine.start();
