import Alpine from 'alpinejs';
import { copyAccount } from './invitation/copy-account.js';
import { countdown } from './invitation/countdown.js';
import { withMusic } from './invitation/music-player.js';
import { rsvpForm } from './invitation/rsvp-form.js';
import { wishBoard } from './invitation/wish-board.js';

window.Alpine = Alpine;

Alpine.data('withMusic', withMusic);
Alpine.data('countdown', countdown);
Alpine.data('rsvpForm', rsvpForm);
Alpine.data('wishBoard', wishBoard);
Alpine.data('copyAccount', copyAccount);
Alpine.start();
