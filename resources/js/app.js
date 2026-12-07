import './bootstrap';
import {
    createIcons, Award, Bell, BookOpen, Building2, CheckCircle2, ChevronRight, Fingerprint,
    GraduationCap, HeartPulse, Home, Leaf, LineChart, List, LogOut, School, User,
} from 'lucide';

// Only the icons the views use (data-lucide="..."), instead of the full lucide@latest bundle from unpkg.
// Add new icons here when a view starts using them.
const icons = {
    Award, Bell, BookOpen, Building2, CheckCircle2, ChevronRight, Fingerprint,
    GraduationCap, HeartPulse, Home, Leaf, LineChart, List, LogOut, School, User,
};

// The layout calls lucide.createIcons() on every Turbo visit.
window.lucide = { createIcons: () => createIcons({ icons }) };
window.lucide.createIcons();
