import {
    ArrowRight,
    ArrowUpRight,
    BarChart3,
    Bell,
    BookOpen,
    Box,
    Braces,
    BrainCircuit,
    BriefcaseBusiness,
    Building2,
    Calendar,
    ChevronDown,
    CloudCog,
    Code2,
    Copy,
    CreditCard,
    FolderKanban,
    Gift,
    HeartHandshake,
    Home,
    KeyRound,
    LayoutDashboard,
    Lightbulb,
    Link2,
    Mail,
    Menu,
    MessageCircle,
    Newspaper,
    PackageOpen,
    PenTool,
    RefreshCw,
    Rocket,
    Search,
    ShieldCheck,
    Sparkles,
    TableProperties,
    Terminal,
    TextCursorInput,
    User,
    Users,
    WandSparkles,
    Wrench,
    X,
    createIcons,
} from 'lucide'
import {
    countText,
    formatJson,
    generatePassword,
    slugifyVietnamese,
} from './utilities.js'

const $ = (selector, scope = document) => scope.querySelector(selector)
const $$ = (selector, scope = document) => [...scope.querySelectorAll(selector)]

// Explicit icon registry keeps the production bundle lean through tree-shaking.
const icons = {
    ArrowRight,
    ArrowUpRight,
    BarChart3,
    Bell,
    BookOpen,
    Box,
    Braces,
    BrainCircuit,
    BriefcaseBusiness,
    Building2,
    Calendar,
    ChevronDown,
    CloudCog,
    Code2,
    Copy,
    CreditCard,
    FolderKanban,
    Gift,
    HeartHandshake,
    Home,
    KeyRound,
    LayoutDashboard,
    Lightbulb,
    Link2,
    Mail,
    Menu,
    MessageCircle,
    Newspaper,
    PackageOpen,
    PenTool,
    RefreshCw,
    Rocket,
    Search,
    ShieldCheck,
    Sparkles,
    TableProperties,
    Terminal,
    TextCursorInput,
    User,
    Users,
    WandSparkles,
    Wrench,
    X,
}

async function copyText(text) {
    if (!text) return false

    try {
        if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(text)
            return true
        }

        const fallback = document.createElement('textarea')
        fallback.value = text
        fallback.style.position = 'fixed'
        fallback.style.opacity = '0'
        document.body.appendChild(fallback)
        fallback.select()
        const copied = document.execCommand('copy')
        fallback.remove()
        return copied
    } catch {
        return false
    }
}

function initDesktopNavigation() {
    const dropdowns = $$('[data-dropdown]')

    const closeDropdowns = (except = null) => {
        dropdowns.forEach((dropdown) => {
            if (dropdown === except) return
            dropdown.removeAttribute('data-open')
            $('[data-dropdown-toggle]', dropdown)?.setAttribute('aria-expanded', 'false')
        })
    }

    dropdowns.forEach((dropdown) => {
        const toggle = $('[data-dropdown-toggle]', dropdown)

        toggle?.addEventListener('click', (event) => {
            event.preventDefault()
            event.stopPropagation()
            const willOpen = dropdown.dataset.open !== 'true'
            closeDropdowns(dropdown)
            dropdown.toggleAttribute('data-open', willOpen)
            toggle.setAttribute('aria-expanded', String(willOpen))
        })
    })

    document.addEventListener('click', () => closeDropdowns())
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeDropdowns()
    })
}

function initMobileNavigation() {
    const toggle = $('#mobile-menu-toggle')
    const panel = $('#mobile-navigation')

    if (!toggle || !panel) return

    toggle.addEventListener('click', () => {
        const isOpen = toggle.getAttribute('aria-expanded') === 'true'
        toggle.setAttribute('aria-expanded', String(!isOpen))
        panel.classList.toggle('hidden', isOpen)
        toggle.setAttribute('aria-label', isOpen ? 'Mở menu' : 'Đóng menu')

        const icon = $('[data-lucide]', toggle)
        icon?.setAttribute('data-lucide', isOpen ? 'menu' : 'x')
        createIcons({ icons })
    })

    $$('[data-mobile-submenu-toggle]', panel).forEach((submenuToggle) => {
        const submenu = document.getElementById(submenuToggle.getAttribute('aria-controls'))
        if (!submenu) return

        submenuToggle.addEventListener('click', () => {
            const isOpen = submenuToggle.getAttribute('aria-expanded') === 'true'
            submenuToggle.setAttribute('aria-expanded', String(!isOpen))
            submenu.classList.toggle('hidden', isOpen)
        })
    })

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1280) {
            panel.classList.add('hidden')
            toggle.setAttribute('aria-expanded', 'false')
        }
    })
}

function initPasswordTool() {
    const container = $('[data-utility="password"]')
    if (!container) return

    const output = $('#password-output', container)
    const status = $('#password-status', container)
    const lengthInput = $('#password-length', container)
    const lengthRange = $('#password-length-range', container)
    const optionInputs = $$('[data-password-option]', container)

    const syncLength = (source, target) => {
        target.value = source.value
    }

    const renderPassword = () => {
        const selections = Object.fromEntries(
            optionInputs.map((input) => [input.value, input.checked]),
        )

        try {
            output.textContent = generatePassword({
                ...selections,
                length: lengthInput.value,
            })
            status.textContent = 'Mật khẩu được tạo cục bộ và không rời khỏi trình duyệt.'
            status.className = 'mt-3 min-h-5 text-xs text-emerald-400'
        } catch (error) {
            output.textContent = ''
            status.textContent = error.message
            status.className = 'mt-3 min-h-5 text-xs text-red-400'
        }
    }

    lengthInput.addEventListener('input', () => syncLength(lengthInput, lengthRange))
    lengthRange.addEventListener('input', () => syncLength(lengthRange, lengthInput))
    $('#password-generate', container)?.addEventListener('click', renderPassword)
    optionInputs.forEach((input) => input.addEventListener('change', renderPassword))
    renderPassword()
}

function initSlugTool() {
    const input = $('#slug-input')
    const output = $('#slug-output')
    const status = $('#slug-status')

    if (!input || !output) return

    input.addEventListener('input', () => {
        output.value = slugifyVietnamese(input.value) || 'slug-se-hien-thi-o-day'
        status.textContent = input.value ? 'Slug được cập nhật tự động.' : ''
        status.className = 'mt-3 min-h-5 text-xs text-slate-500'
    })

    $('#slug-copy')?.addEventListener('click', async () => {
        const copied = await copyText(output.value)
        status.textContent = copied ? 'Đã sao chép slug.' : 'Không thể sao chép tự động.'
        status.className = `mt-3 min-h-5 text-xs ${copied ? 'text-emerald-400' : 'text-red-400'}`
    })
}

function initJsonTool() {
    const input = $('#json-input')
    const output = $('#json-output')
    const status = $('#json-status')

    if (!input || !output || !status) return

    const render = (quiet = false) => {
        const value = input.value.trim()

        if (!value) {
            output.value = ''
            status.textContent = ''
            return false
        }

        try {
            output.value = formatJson(value)
            status.textContent = quiet ? 'JSON hợp lệ.' : 'JSON hợp lệ và đã được định dạng.'
            status.className = 'min-h-5 text-xs text-emerald-400'
            return true
        } catch (error) {
            output.value = ''
            status.textContent = `Lỗi cú pháp: ${error.message}`
            status.className = 'min-h-5 text-xs text-red-400'
            return false
        }
    }

    input.addEventListener('input', () => render(true))
    $('#json-format')?.addEventListener('click', () => render(false))
    $('#json-copy')?.addEventListener('click', async () => {
        if (!output.value && !render(false)) return
        const copied = await copyText(output.value)
        status.textContent = copied ? 'Đã sao chép JSON.' : 'Không thể sao chép tự động.'
        status.className = `min-h-5 text-xs ${copied ? 'text-emerald-400' : 'text-red-400'}`
    })
}

function initCounterTool() {
    const input = $('#counter-input')
    if (!input) return

    const render = () => {
        const counts = countText(input.value)
        $('#count-characters').textContent = counts.characters.toLocaleString('vi-VN')
        $('#count-no-spaces').textContent = counts.noSpaces.toLocaleString('vi-VN')
        $('#count-words').textContent = counts.words.toLocaleString('vi-VN')
        $('#count-lines').textContent = counts.lines.toLocaleString('vi-VN')
    }

    input.addEventListener('input', render)
    render()
}

function initApp() {
    createIcons({ icons })
    initDesktopNavigation()
    initMobileNavigation()
    initPasswordTool()
    initSlugTool()
    initJsonTool()
    initCounterTool()
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initApp)
} else {
    initApp()
}
