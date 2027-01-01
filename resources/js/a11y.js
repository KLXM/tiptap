/*
 * Accessibility hints while writing (WCAG 2.2): soft, never blocking. A small line below the text lists what needs a
 * look – vague link texts (2.4.4), skipped heading levels (1.3.1), empty headings, tables without header row (1.3.1),
 * images without alt text (1.1.1). „Zeigen“ selects the spot. What the website fixes on its own (notice for new windows,
 * file type and size, scope of header cells – Klxm\Tiptap\Accessibility) is only mentioned in the link dialog.
 * Off per profile with `a11yHints: false`.
 */
import {el} from './editor.js';
import {t} from './i18n.js';

const VAGUE = /^(?:hier|hier klicken|klicken sie hier|klick hier|mehr|mehr erfahren|mehr lesen|mehr infos|weiter|weiterlesen|details|link|info|infos|here|click here|more|read more|learn more|continue|go)[\s.!…:→»>-]*$/i;
const FILE = /\.(pdf|docx?|xlsx?|pptx?|odt|ods|odp|rtf|csv|txt|zip|epub|mp3|m4a|wav|ics|vcf)(?:[?#]|$)/i;

/** Is the link text too vague to name the target? */
export function vagueLink(text) {
    return VAGUE.test(String(text ?? '').trim());
}

/** File type of a link address (media://…, /media/…, https://…/x.pdf) or null */
export function fileType(href) {
    const m = FILE.exec(String(href ?? '').replace(/^media:\/\//, '/'));
    return m ? m[1].toUpperCase() : null;
}

/**
 * Hints for the document: [{message, pos}] – pos is the start of the node to select.
 * @param {import('@tiptap/core').Editor} editor
 */
export function check(editor, {headings = [1, 2, 3, 4, 5, 6]} = {}) {
    const hints = [];
    const {doc} = editor.state;
    const linkType = editor.schema.marks.link;
    let lastLevel = 0;
    let first = true;
    const top = Math.min(...headings);
    doc.descendants((node, pos) => {
        if ('heading' === node.type.name) {
            const level = node.attrs.level;
            if (!node.textContent.trim()) {
                hints.push({message: t('a11yEmptyHeading'), pos});
            } else if (first && level > top + 1) {
                hints.push({message: t('a11yHeadingFirst', level), pos});
            } else if (lastLevel && level > lastLevel + 1) {
                hints.push({message: t('a11yHeadingSkip', node.textContent.trim().slice(0, 40), level, lastLevel), pos});
            }
            lastLevel = level;
            first = false;
            return false;
        }
        if ('table' === node.type.name) {
            const row = node.firstChild;
            if (row && !row.content.content.some(cell => 'tableHeader' === cell.type.name)) {
                hints.push({message: t('a11yTableHeader'), pos});
            }
            return false;
        }
        if ('image' === node.type.name) {
            // null = from the media pool (checked there), '' = decorative; only external images need their own text
            if (!node.attrs.media && null === node.attrs.alt) {
                hints.push({message: t('a11yImageAlt'), pos});
            }
            return false;
        }
        if (node.isText && linkType) {
            const mark = node.marks.find(m => m.type === linkType);
            if (mark && vagueLink(linkText(doc, pos, mark))) {
                const text = linkText(doc, pos, mark);
                if (!hints.some(h => h.link === mark.attrs.href + '|' + text)) {
                    hints.push({message: t('a11yVagueLink', text), pos, link: mark.attrs.href + '|' + text});
                }
            }
        }
        return true;
    });
    return hints;
}

/** Whole text of the link the text node at pos belongs to */
function linkText(doc, pos, mark) {
    const $pos = doc.resolve(pos);
    const parent = $pos.parent;
    let text = '';
    let inLink = false;
    let found = false;
    parent.forEach((child, offset) => {
        if (found) {
            return;
        }
        const at = $pos.start() + offset;
        const has = child.isText && child.marks.some(m => m.eq(mark));
        if (has) {
            text += child.text;
            inLink = true;
        } else if (inLink) {
            if (at > pos) {
                found = true;
            } else {
                text = '';
                inLink = false;
            }
        }
    });
    return text.trim();
}

/** Line with the hints below the text (inside the editor's footer) */
export class A11yPanel {
    constructor(ui) {
        this.ui = ui;
        this.box = el('details', {className: 'rex-tiptap-a11y', hidden: true});
        this.summary = el('summary', {className: 'rex-tiptap-a11y-summary'});
        this.list = el('ul', {className: 'rex-tiptap-a11y-list'});
        this.box.append(this.summary, this.list);
        this.timer = 0;
        this.key = '';
    }

    get element() {
        return this.box;
    }

    /** Check after a short pause in typing */
    schedule() {
        clearTimeout(this.timer);
        this.timer = setTimeout(() => this.render(), 600);
    }

    render() {
        const {editor, config} = this.ui;
        if (!editor || editor.isDestroyed || this.ui.sourceMode) {
            return;
        }
        const hints = check(editor, {headings: config.headings});
        const key = hints.map(h => h.message + '@' + h.pos).join('\n');
        if (key === this.key) {
            return;
        }
        this.key = key;
        this.box.hidden = !hints.length;
        this.summary.textContent = t('a11yHints', hints.length);
        this.list.replaceChildren(...hints.map(h => el('li', {},
            el('span', {text: h.message + ' '}),
            el('button', {type: 'button', className: 'rex-tiptap-a11y-show', text: t('a11yShow'), onclick: () => this.show(h.pos)}))));
    }

    show(pos) {
        const {editor} = this.ui;
        const node = editor.state.doc.nodeAt(pos);
        const chain = editor.chain().focus();
        if (node && !node.isText && !node.isTextblock) {
            chain.setNodeSelection(pos).scrollIntoView().run();
        } else {
            chain.setTextSelection(pos + (node?.isTextblock ? 1 : 0)).scrollIntoView().run();
        }
    }

    destroy() {
        clearTimeout(this.timer);
    }
}
