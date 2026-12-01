import {
    createIcons,
    ArrowDown,
    ArrowRight,
    ArrowUpRight,
    Building2,
    Check,
    Clock,
    Compass,
    Cpu,
    Factory,
    Layers,
    Mail,
    MapPin,
    Menu,
    Phone,
    ShieldCheck,
    Wrench,
    X,
    Zap,
} from 'lucide';

const iconRegistry = {
    ArrowDown,
    ArrowRight,
    ArrowUpRight,
    Building2,
    Check,
    Clock,
    Compass,
    Cpu,
    Factory,
    Layers,
    Mail,
    MapPin,
    Menu,
    Phone,
    ShieldCheck,
    Wrench,
    X,
    Zap,
};

/**
 * Hydrate all <i data-lucide="..."> placeholders using tree-shaken icons.
 */
export function renderIcons(root = document) {
    createIcons({
        icons: iconRegistry,
        nameAttr: 'data-lucide',
        attrs: {
            'stroke-width': '1.6',
            'aria-hidden': 'true',
        },
        root,
    });
}
