/**
 * Pure utility functions used by the MyLabs interactive tools.
 * Keeping them DOM-free makes the behavior straightforward to test.
 */

const CHARACTER_SETS = {
    uppercase: 'ABCDEFGHIJKLMNOPQRSTUVWXYZ',
    lowercase: 'abcdefghijklmnopqrstuvwxyz',
    numbers: '0123456789',
    symbols: '!@#$%^&*()_+-=[]{};:,.?',
}

function secureRandomIndex(max, cryptoProvider = globalThis.crypto) {
    if (!Number.isInteger(max) || max <= 0) {
        throw new RangeError('Giới hạn ngẫu nhiên phải là số nguyên dương.')
    }

    if (!cryptoProvider?.getRandomValues) {
        throw new Error('Trình duyệt không hỗ trợ Crypto API.')
    }

    const maxUint32 = 0x100000000
    const limit = maxUint32 - (maxUint32 % max)
    const buffer = new Uint32Array(1)
    let value

    do {
        cryptoProvider.getRandomValues(buffer)
        value = buffer[0]
    } while (value >= limit)

    return value % max
}

export function generatePassword(options = {}, cryptoProvider = globalThis.crypto) {
    const {
        length = 16,
        uppercase = true,
        lowercase = true,
        numbers = true,
        symbols = true,
    } = options

    const selectedSets = Object.entries({ uppercase, lowercase, numbers, symbols })
        .filter(([, enabled]) => enabled)
        .map(([name]) => CHARACTER_SETS[name])

    if (selectedSets.length === 0) {
        throw new Error('Hãy chọn ít nhất một nhóm ký tự.')
    }

    const safeLength = Math.min(64, Math.max(8, Number.parseInt(length, 10) || 16))
    const password = selectedSets.map((set) => set[secureRandomIndex(set.length, cryptoProvider)])
    const pool = selectedSets.join('')

    while (password.length < safeLength) {
        password.push(pool[secureRandomIndex(pool.length, cryptoProvider)])
    }

    for (let index = password.length - 1; index > 0; index -= 1) {
        const swapIndex = secureRandomIndex(index + 1, cryptoProvider)
        ;[password[index], password[swapIndex]] = [password[swapIndex], password[index]]
    }

    return password.join('')
}

export function slugifyVietnamese(value = '') {
    return value
        .trim()
        .replace(/[Đđ]/g, (letter) => (letter === 'Đ' ? 'D' : 'd'))
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase()
        .replace(/&/g, ' va ')
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '')
        .replace(/-{2,}/g, '-')
}

export function formatJson(value) {
    const parsed = JSON.parse(value)
    return JSON.stringify(parsed, null, 2)
}

export function countText(value = '') {
    const trimmed = value.trim()

    return {
        characters: value.length,
        noSpaces: value.replace(/\s/g, '').length,
        words: trimmed ? trimmed.split(/\s+/u).length : 0,
        lines: value ? value.split(/\r\n|\r|\n/u).length : 0,
    }
}
