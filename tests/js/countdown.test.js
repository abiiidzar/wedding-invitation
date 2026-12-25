import assert from 'node:assert/strict';
import test from 'node:test';
import { countdown } from '../../resources/js/invitation/countdown.js';

function values(clock) {
    return [clock.days, clock.hours, clock.minutes, clock.seconds];
}

test('uses the event offset and updates across midnight', t => {
    t.mock.timers.enable({ apis: ['Date', 'setTimeout'], now: Date.parse('2027-05-01T16:00:00Z') });
    const clock = countdown('2027-05-03T00:00:00+08:00');
    clock.init();
    assert.deepEqual(values(clock), [1, 0, 0, 0]);
    t.mock.timers.tick(1000);
    assert.deepEqual(values(clock), [0, 23, 59, 59]);
    clock.destroy();
    t.mock.timers.tick(1000);
    assert.deepEqual(values(clock), [0, 23, 59, 59]);
});

test('a delayed tick catches up and stops scheduling at zero', t => {
    let now = Date.parse('2027-05-01T00:00:00Z');
    t.mock.method(Date, 'now', () => now);
    const schedule = t.mock.method(globalThis, 'setTimeout', () => 1);
    const clock = countdown('2027-05-01T07:01:05+07:00');
    clock.init();
    assert.deepEqual(values(clock), [0, 0, 1, 5]);
    now += 63000;
    schedule.mock.calls[0].arguments[0]();
    assert.deepEqual(values(clock), [0, 0, 0, 2]);
    now += 2000;
    schedule.mock.calls[1].arguments[0]();
    assert.deepEqual(values(clock), [0, 0, 0, 0]);
    assert.equal(schedule.mock.callCount(), 2);
});

test('missing, invalid and expired targets do not start a timer', t => {
    const schedule = t.mock.method(globalThis, 'setTimeout', () => 1);
    for (const target of [null, '', 'invalid', '2000-01-01T00:00:00Z']) {
        const clock = countdown(target);
        clock.init();
        assert.deepEqual(values(clock), [0, 0, 0, 0]);
    }
    assert.equal(schedule.mock.callCount(), 0);
});
