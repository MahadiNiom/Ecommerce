import './bootstrap';

import Alpine from 'alpinejs';
import { registerSearchableSelect } from './filter-select';
import { initSearch } from './search';

window.Alpine = Alpine;

registerSearchableSelect(Alpine);
Alpine.start();

initSearch();
