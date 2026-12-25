import assert from 'node:assert/strict';
import test from 'node:test';
import { withMusic } from '../../resources/js/invitation/music-player.js';

class AudioStub extends EventTarget {
    paused = true;
    volume = 1;

    async play() {
        this.paused = false;
        this.dispatchEvent(new Event('playing'));
    }

    pause() {
        this.paused = true;
        this.dispatchEvent(new Event('pause'));
    }
}

test('an invitation without audio can still open', async () => {
    const app = withMusic({ $refs: {}, openInvitation() { this.open = true; this.playMusic(); } });
    app.openInvitation();
    await app.toggleMusic();
    assert.equal(app.open, true);
    assert.equal(app.musicPlaying, false);
});

test('public controls reflect autoplay, pause, resume and media errors', async () => {
    const audio = new AudioStub();
    await audio.play();
    const app = withMusic({ $refs: { audio } }, 0.6);
    app.initMusic(audio);
    assert.equal(app.musicPlaying, true);
    app.toggleMusic();
    assert.equal(app.musicPlaying, false);
    await app.toggleMusic();
    assert.equal(audio.volume, 0.6);
    assert.equal(app.musicPlaying, true);
    audio.error = new Error('Media unavailable');
    audio.dispatchEvent(new Event('error'));
    assert.equal(app.musicPlaying, false);
});

test('blocked playback allows retry without changing the default volume', async () => {
    const audio = new AudioStub();
    const app = withMusic({ $refs: { audio } });
    app.initMusic(audio);
    audio.play = () => Promise.reject(new Error('Playback blocked'));
    await app.playMusic();
    assert.equal(app.musicPlaying, false);
    delete audio.play;
    await app.playMusic();
    assert.equal(app.musicPlaying, true);
    assert.equal(audio.volume, 1);
    audio.ended = true;
    audio.dispatchEvent(new Event('ended'));
    assert.equal(app.musicPlaying, false);
});
