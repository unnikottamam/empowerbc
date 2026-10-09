/**
 * Lucide icons — only the icons listed here are bundled.
 * Add new imports here when a template needs a new icon.
 * Webpack tree-shakes everything else out of the lucide package.
 *
 * PHP usage: empower_icon( 'mail', 'w-4 h-4 text-primary' )
 * Outputs:   <i data-lucide="mail" class="w-4 h-4 text-primary"></i>
 * Lucide JS replaces each <i data-lucide> with an inline <svg>,
 * transferring all attributes (class, aria-*, etc.) to the svg element.
 *
 * empowerCreateIcons() is exposed globally so dynamic content (e.g. AJAX-loaded
 * post cards) can re-run icon replacement after injecting new HTML.
 */

import {
	createIcons,

	// ── Navigation ──────────────────────────────────────────────────────────
	Menu,
	X,
	ChevronDown,

	// ── Contact / footer ────────────────────────────────────────────────────
	Mail,
	Phone,
	MapPin,

	// ── Content ─────────────────────────────────────────────────────────────
	FileText,
	Search,
	ArrowRight,
	ExternalLink,

	// ── Document Library ────────────────────────────────────────────────────
	Download,
	Link2,
	Lock,
	Send,
	Tag,
	ArrowLeft,

	// ── Projects ─────────────────────────────────────────────────────────────
	Calendar,
	CheckCircle2,
	Clock,

	// ── ACF Icon / Badge / Icon Cards blocks ──────────────────────────────────────────
	Star,
	Shield,
	Zap,
	Globe,
	Users,
	Settings,
	Award,
	Lightbulb,
	Target,
	Heart,
	Briefcase,
	Building2,
	Info,
	AlertTriangle,
	HelpCircle,
	Home,
	ArrowUp,
	ArrowDown,
	TrendingUp,
	Layers,
	BarChart2,
	Leaf,
	Handshake,
	Plus,
	ChevronRight,
	ChevronUp,
	Rocket,
	BadgeCheck,

	// ── Programs / values / support (nonprofit) ────────────────────────────
	Compass,
	GraduationCap,
	Soup,
	HandHeart,
	CreditCard,
	Telescope,
	Sparkles,
	Sprout,

	// ── Industry / Materials ───────────────────────────────────────────────
	Beaker,
	Droplet,
	Stone,
	HardHat,

	// ── Audio player ──────────────────────────────────────────────────────
	Volume2,
	VolumeX,

	// ── Social Media ──────────────────────────────────────────────────────
	Facebook,
	Twitter,
	Instagram,
	Linkedin,

} from 'lucide';

const iconMap = {
	Menu,
	X,
	ChevronDown,
	Mail,
	Phone,
	MapPin,
	FileText,
	Search,
	ArrowRight,
	ExternalLink,
	Download,
	Link2,
	Lock,
	Send,
	Tag,
	ArrowLeft,
	Calendar,
	CheckCircle2,
	Clock,
	// ACF block icons
	Star,
	Shield,
	Zap,
	Globe,
	Users,
	Settings,
	Award,
	Lightbulb,
	Target,
	Heart,
	Briefcase,
	Building2,
	Info,
	AlertTriangle,
	HelpCircle,
	Home,
	ArrowUp,
	ArrowDown,
	TrendingUp,
	Layers,
	BarChart2,
	Leaf,
	Handshake,
	Plus,
	ChevronRight,
	ChevronUp,
	Rocket,
	BadgeCheck,
	// Programs / values / support
	Compass,
	GraduationCap,
	Soup,
	HandHeart,
	CreditCard,
	Telescope,
	Sparkles,
	Sprout,
	// Industry / Materials
	Beaker,
	Droplet,
	Stone,
	HardHat,
	// Audio player
	Volume2,
	VolumeX,
	// Social Media
	Facebook,
	Twitter,
	Instagram,
	Linkedin,
};

function runCreateIcons() {
	createIcons({
		icons: iconMap,
		attrs: { 'stroke-width': 1.75 },
	});
}

// Boot on DOM ready.
document.addEventListener('DOMContentLoaded', runCreateIcons);

// Expose globally so AJAX-loaded content can re-trigger icon replacement.
window.empowerCreateIcons = runCreateIcons;
