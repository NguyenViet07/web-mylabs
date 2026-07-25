import assert from 'node:assert/strict'
import { webcrypto } from 'node:crypto'
import test from 'node:test'

import {
    countText,
    formatJson,
    generatePassword,
    slugifyVietnamese,
} from '../resources/js/utilities.js'

test('generatePassword respects length and enabled character sets', () => {
    const password = generatePassword(
        {
            length: 24,
            uppercase: true,
            lowercase: true,
            numbers: true,
            symbols: false,
        },
        webcrypto,
    )

    assert.equal(password.length, 24)
    assert.match(password, /[A-Z]/)
    assert.match(password, /[a-z]/)
    assert.match(password, /[0-9]/)
    assert.doesNotMatch(password, /[^A-Za-z0-9]/)
})

test('generatePassword rejects empty character selection', () => {
    assert.throws(
        () => generatePassword({
            uppercase: false,
            lowercase: false,
            numbers: false,
            symbols: false,
        }, webcrypto),
        /ít nhất một nhóm ký tự/,
    )
})

test('slugifyVietnamese removes Vietnamese diacritics and punctuation', () => {
    assert.equal(
        slugifyVietnamese('Thắp ý tưởng & Xây tương lai!'),
        'thap-y-tuong-va-xay-tuong-lai',
    )
    assert.equal(slugifyVietnamese('Đổi mới sáng tạo'), 'doi-moi-sang-tao')
})

test('formatJson returns consistently indented JSON', () => {
    assert.equal(
        formatJson('{"name":"MyLabs","active":true}'),
        '{\n  "name": "MyLabs",\n  "active": true\n}',
    )
    assert.throws(() => formatJson('{"name":}'))
})

test('countText returns realtime editorial metrics', () => {
    assert.deepEqual(countText('MyLabs tạo giá trị.\nBền vững.'), {
        characters: 29,
        noSpaces: 24,
        words: 6,
        lines: 2,
    })
    assert.deepEqual(countText(''), {
        characters: 0,
        noSpaces: 0,
        words: 0,
        lines: 0,
    })
})
