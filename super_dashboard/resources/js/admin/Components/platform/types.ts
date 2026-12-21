/** Shapes shared by the Platform pages (Media Library, Domain Manager). */

export interface MediaRow {
    id: number;
    name: string;
    title: string | null;
    alt_text: string | null;
    folder: string;
    kind: 'image' | 'video' | string;
    mime_type: string;
    is_vector: boolean;
    size: number;
    width: number | null;
    height: number | null;
    url: string;
    thumb: string | null;
    agency: { id: number; name: string } | null;
    is_shared: boolean;
    usage_count: number;
    can_edit: boolean;
    created_at: string | null;
}

export interface MediaDetail extends MediaRow {
    caption: string | null;
    credit: string | null;
    tags: string[];
    original_name: string | null;
    source_url: string | null;
    uploaded_by: string | null;
    updated_at: string | null;
    preview: string;
    is_croppable: boolean;
    variants: Array<{ width: number; url: string }>;
    variants_pending: boolean;
    usage: Array<{ label: string; where: string; agency: string | null }>;
}

export interface DomainRow {
    id: number;
    host: string;
    url: string;
    type: 'subdomain' | 'custom';
    type_label: string;
    status: 'pending' | 'active' | 'failed' | 'disabled';
    status_label: string;
    is_primary: boolean;
    is_verified: boolean;
    ssl_status: string;
    verification_method: string | null;
    verified_at: string | null;
    last_checked_at: string | null;
    last_error: string | null;
    created_at: string | null;
    agency: { id: number; name: string | null; status: string | null };
    dns: { txt_name: string; txt_value: string; cname_name: string; cname_target: string } | null;
}

export interface DomainPlatform {
    base_domain: string;
    cname_target: string;
    scheme: string;
    verifier: string;
}
