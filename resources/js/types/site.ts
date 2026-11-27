export interface SeoMeta {
    title: string;
    description?: string;
    canonical?: string;
    ogImage?: string;
}

export interface SiteProject {
    title: string;
    slug: string;
    category: 'kitchen' | 'memorial' | 'other';
    style?: string;
    description?: string;
    stone_type?: string;
    finish?: string;
    location?: string;
    image: string;
    image_url: string;
    gallery_urls: string[];
    is_inspiration: boolean;
}

export interface SiteStone {
    name: string;
    slug: string;
    colour: string;
    finish?: string;
    pattern?: string;
    description?: string;
    applications?: string[];
    image: string;
    image_url: string;
}

export interface SitePost {
    title: string;
    slug: string;
    category: string;
    excerpt?: string;
    body?: string;
    image?: string;
    image_url?: string;
    published_at?: string;
}

export interface SiteTestimonial {
    name: string;
    location?: string;
    service?: string;
    quote: string;
}

export interface ServiceInfo {
    slug: string;
    name: string;
    summary: string;
    items: string[];
}

export interface ProcessStep {
    step: string;
    detail: string;
}

export interface FaqItem {
    q: string;
    a: string;
}

export interface SiteConfig {
    name: string;
    tagline?: string;
    whatsapp?: string;
    phone?: string;
    email?: string;
    address?: string;
    hours?: string;
    social?: Record<string, string>;
    googleBusinessUrl?: string;
}

export interface Paginated<T> {
    data: T[];
    links: { url: string | null; label: string; active: boolean }[];
}

export interface AdminQuote {
    id: number;
    name: string;
    whatsapp: string;
    email?: string;
    country: string;
    city?: string;
    service: string;
    project_location?: string;
    preferred_stone?: string;
    dimensions?: string;
    budget?: string;
    message?: string;
    details?: Record<string, string | boolean | null>;
    attachments?: { path: string; name: string; mime?: string }[];
    status: string;
    created_at: string;
}
