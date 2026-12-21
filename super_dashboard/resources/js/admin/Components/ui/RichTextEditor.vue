<script setup lang="ts">
/**
 * Minimal rich-text editor (TipTap). Only produces the formatting the server-side
 * HtmlSanitizer allows: paragraphs, h2–h4, bold, italic, lists, blockquote and links.
 */
import Link from '@tiptap/extension-link';
import StarterKit from '@tiptap/starter-kit';
import { EditorContent, useEditor } from '@tiptap/vue-3';
import { Bold, Heading2, Heading3, Italic, Link as LinkIcon, List, ListOrdered, Quote, Unlink } from '@lucide/vue';
import { onBeforeUnmount, watch } from 'vue';

const model = defineModel<string | null>();

const props = defineProps<{ placeholder?: string }>();

const editor = useEditor({
    content: model.value ?? '',
    extensions: [
        StarterKit.configure({ heading: { levels: [2, 3, 4] }, code: false, codeBlock: false, link: false }),
        Link.configure({ openOnClick: false, autolink: true, protocols: ['http', 'https', 'mailto', 'tel'] }),
    ],
    editorProps: { attributes: { class: 'tiptap', 'data-placeholder': props.placeholder ?? '' } },
    onUpdate: ({ editor }) => {
        model.value = editor.isEmpty ? '' : editor.getHTML();
    },
});

// External changes (form reset, switching the edited record) replace the content.
watch(model, (value) => {
    if (editor.value && (value ?? '') !== (editor.value.isEmpty ? '' : editor.value.getHTML())) {
        editor.value.commands.setContent(value ?? '', { emitUpdate: false });
    }
});

onBeforeUnmount(() => editor.value?.destroy());

function setLink(): void {
    if (!editor.value) return;
    const previous = editor.value.getAttributes('link').href as string | undefined;
    const url = window.prompt('Link URL (https://…, /page, mailto: or tel:)', previous ?? 'https://');
    if (url === null) return;
    if (url.trim() === '') {
        editor.value.chain().focus().unsetLink().run();
        return;
    }
    if (!/^(https?:\/\/|mailto:|tel:|\/(?!\/)|#)/i.test(url.trim())) {
        window.alert('Links must start with https://, /, mailto: or tel:');
        return;
    }
    editor.value.chain().focus().extendMarkRange('link').setLink({ href: url.trim() }).run();
}

const button = 'inline-grid size-7 place-items-center rounded text-muted transition hover:bg-ink/5 hover:text-ink aria-pressed:bg-ink aria-pressed:text-white';
</script>

<template>
    <div class="overflow-hidden rounded-md border border-line-strong bg-surface transition focus-within:border-brand-500 focus-within:ring-4 focus-within:ring-brand-500/15">
        <div v-if="editor" class="flex flex-wrap items-center gap-0.5 border-b border-line bg-canvas/60 px-1.5 py-1" role="toolbar" aria-label="Formatting">
            <button type="button" :class="button" :aria-pressed="editor.isActive('bold')" aria-label="Bold" @click="editor.chain().focus().toggleBold().run()"><Bold class="size-4" /></button>
            <button type="button" :class="button" :aria-pressed="editor.isActive('italic')" aria-label="Italic" @click="editor.chain().focus().toggleItalic().run()"><Italic class="size-4" /></button>
            <span class="mx-1 h-4 w-px bg-line-strong" aria-hidden="true" />
            <button type="button" :class="button" :aria-pressed="editor.isActive('heading', { level: 2 })" aria-label="Heading" @click="editor.chain().focus().toggleHeading({ level: 2 }).run()"><Heading2 class="size-4" /></button>
            <button type="button" :class="button" :aria-pressed="editor.isActive('heading', { level: 3 })" aria-label="Subheading" @click="editor.chain().focus().toggleHeading({ level: 3 }).run()"><Heading3 class="size-4" /></button>
            <span class="mx-1 h-4 w-px bg-line-strong" aria-hidden="true" />
            <button type="button" :class="button" :aria-pressed="editor.isActive('bulletList')" aria-label="Bullet list" @click="editor.chain().focus().toggleBulletList().run()"><List class="size-4" /></button>
            <button type="button" :class="button" :aria-pressed="editor.isActive('orderedList')" aria-label="Numbered list" @click="editor.chain().focus().toggleOrderedList().run()"><ListOrdered class="size-4" /></button>
            <button type="button" :class="button" :aria-pressed="editor.isActive('blockquote')" aria-label="Quote" @click="editor.chain().focus().toggleBlockquote().run()"><Quote class="size-4" /></button>
            <span class="mx-1 h-4 w-px bg-line-strong" aria-hidden="true" />
            <button type="button" :class="button" :aria-pressed="editor.isActive('link')" aria-label="Add link" @click="setLink"><LinkIcon class="size-4" /></button>
            <button v-if="editor.isActive('link')" type="button" :class="button" aria-label="Remove link" @click="editor.chain().focus().unsetLink().run()"><Unlink class="size-4" /></button>
        </div>
        <EditorContent :editor="editor" />
    </div>
</template>
