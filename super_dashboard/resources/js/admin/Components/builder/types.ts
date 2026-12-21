import type { MediaSummary } from '@/types';

/** Field types declared by App\Sections\Field. */
export type FieldType =
    | 'text' | 'textarea' | 'richtext' | 'link' | 'image' | 'video_file' | 'video_embed'
    | 'select' | 'toggle' | 'number' | 'repeater' | 'packages' | 'destinations' | 'destination';

/** One field of a section schema, exactly as SectionRegistry::toFrontend() serialises it. */
export interface FieldDef {
    type: FieldType;
    key: string;
    label: string;
    help?: string;
    default: unknown;
    /** text / textarea / link: max length · number / repeater: upper bound */
    max?: number;
    min?: number;
    options?: Record<string, string>;
    /** Only shown while every listed sibling field has the given value. */
    show_when?: Record<string, string>;
    /** repeater: the fields of one row */
    fields?: FieldDef[];
    /** repeater: key of the row field used as the collapsed row title */
    item_label?: string;
}

export interface SectionDef {
    type: string;
    label: string;
    description: string;
    icon: string;
    fields: FieldDef[];
    defaults: SectionData;
}

export type SectionData = Record<string, any>;

/** A draft section (ContentPresenter::section). */
export interface BuilderSection {
    id: number;
    type: string;
    label: string | null;
    data: SectionData;
    is_visible: boolean;
    hide_on_mobile: boolean;
    hide_on_desktop: boolean;
    dom_id: string;
}

export interface RecordOption {
    id: number;
    label: string;
    sublabel?: string | null;
    thumb?: string | null;
    /** false = assigned, but currently not shown on the website (hidden / unpublished / inactive). */
    available: boolean;
}

export interface BuilderOptions {
    packages: RecordOption[];
    destinations: RecordOption[];
    /** Internal paths offered as suggestions in link fields. */
    links: Array<{ path: string; label: string }>;
}

export type MediaMap = Record<number, MediaSummary>;

/** Draft / publication flags of the page (ContentPresenter::draftState). */
export interface DraftState {
    status: string;
    requires_review: boolean;
    has_unpublished_changes: boolean;
    has_snapshot: boolean;
    can_discard: boolean;
}

export interface BuilderPage extends DraftState {
    id: number;
    title: string;
    slug: string;
    path: string;
    type: string;
    type_label: string;
    is_system: boolean;
    is_home: boolean;
    show_in_sitemap: boolean;
    seo_title: string | null;
    seo_description: string | null;
    seo_robots: string | null;
    og_media_id: number | null;
    og_media: MediaSummary | null;
    published_at: string | null;
    updated_at: string | null;
    builder_url: string;
    preview_url: string;
    live_url: string | null;
}

/** Answer of every section endpoint. */
export interface SectionResponse {
    section: BuilderSection | null;
    order: number[];
    page: DraftState;
    media: MediaMap;
}

export type PreviewDevice = 'desktop' | 'tablet' | 'mobile';

/** A fresh repeater row / section payload from schema defaults (deep copy – defaults are shared objects). */
export function defaultsFor(fields: FieldDef[]): SectionData {
    return Object.fromEntries(fields.map((field) => [field.key, structuredClone(field.default)]));
}

/** Laravel's { "data.x": ["msg"] } → { "data.x": "msg" }. */
export function flattenErrors(errors: Record<string, string[]>): Record<string, string> {
    return Object.fromEntries(Object.entries(errors).map(([key, messages]) => [key, messages[0] ?? 'Invalid value.']));
}
