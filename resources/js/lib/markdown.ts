import DOMPurify from 'dompurify';
import { marked } from 'marked';

export function renderSafeMarkdown(markdown: string): string {
    const parsed = marked.parse(markdown, {
        async: false,
        gfm: true,
        breaks: true,
    });

    const clean = DOMPurify.sanitize(parsed, {
        ALLOWED_TAGS: [
            'h1',
            'h2',
            'h3',
            'h4',
            'h5',
            'h6',
            'p',
            'br',
            'strong',
            'em',
            'b',
            'i',
            's',
            'del',
            'ul',
            'ol',
            'li',
            'blockquote',
            'pre',
            'code',
            'table',
            'thead',
            'tbody',
            'tr',
            'th',
            'td',
            'hr',
            'a',
        ],
        ALLOWED_ATTR: ['href', 'title', 'target', 'rel'],
        ALLOW_DATA_ATTR: false,
        ALLOW_ARIA_ATTR: false,
        FORBID_TAGS: [
            'img',
            'script',
            'style',
            'iframe',
            'object',
            'embed',
            'svg',
            'math',
            'form',
            'input',
            'button',
        ],
        FORBID_ATTR: ['style', 'class', 'id', 'onclick', 'onerror', 'onload'],
    });

    const template = document.createElement('template');
    template.innerHTML = clean;

    template.content.querySelectorAll('a').forEach((link) => {
        const href = link.getAttribute('href') ?? '';
        if (/^(javascript|data|vbscript):/i.test(href)) {
            link.removeAttribute('href');
            return;
        }

        link.setAttribute('target', '_blank');
        link.setAttribute('rel', 'noopener noreferrer');
    });

    template.content
        .querySelectorAll(
            'img, script, style, iframe, object, embed, svg, math, form, input, button',
        )
        .forEach((element) => {
            element.remove();
        });

    return template.innerHTML;
}
