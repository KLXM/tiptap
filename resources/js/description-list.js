/* Description list (dl/dt/dd): terms and their descriptions, e.g. glossaries or FAQs.
 * Enter in a term continues with a description and vice versa, Enter in an empty last entry leaves the list,
 * Tab switches an entry between term and description. */

import {Node} from '@tiptap/core';
import {TextSelection} from '@tiptap/pm/state';

const ITEMS = ['descriptionTerm', 'descriptionDetails'];

/** Depth of the surrounding description list, -1 outside */
export function descriptionListDepth($pos) {
    for (let d = $pos.depth; d > 0; d--) {
        if ('descriptionList' === $pos.node(d).type.name) {
            return d;
        }
    }
    return -1;
}

const item = (name, tag) => Node.create({
    name,
    content: 'inline*',
    defining: true,
    parseHTML: () => [{tag}],
    renderHTML: () => [tag, 0],
});

export const DescriptionTerm = item('descriptionTerm', 'dt');
export const DescriptionDetails = item('descriptionDetails', 'dd');

export const DescriptionList = Node.create({
    name: 'descriptionList',
    group: 'block',
    content: '(descriptionTerm | descriptionDetails)+',
    defining: true,
    parseHTML: () => [{tag: 'dl'}],
    renderHTML: () => ['dl', 0],

    addCommands() {
        return {
            /* Selected paragraphs become a list (alternating term, description), inside a list: back to paragraphs */
            toggleDescriptionList: () => ({state, tr, dispatch}) => {
                const {schema, selection: {$from, $to}} = state;
                const depth = descriptionListDepth($from);
                if (depth > 0) {
                    const paragraphs = [];
                    $from.node(depth).forEach(entry => paragraphs.push(schema.nodes.paragraph.create(null, entry.content)));
                    if (dispatch) {
                        const start = $from.before(depth);
                        tr.replaceWith(start, $from.after(depth), paragraphs);
                        tr.setSelection(TextSelection.near(tr.doc.resolve(start + 1)));
                    }
                    return true;
                }
                const range = $from.blockRange($to);
                if (!range) {
                    return false;
                }
                const blocks = [];
                for (let i = range.startIndex; i < range.endIndex; i++) {
                    const block = range.parent.child(i);
                    if (!block.isTextblock || 'codeBlock' === block.type.name) {
                        return false;
                    }
                    blocks.push(block);
                }
                if (!blocks.length || !range.parent.type.contentMatch.matchType(schema.nodes.descriptionList)) {
                    return false;
                }
                const entries = blocks.map((b, i) => schema.nodes[ITEMS[i % 2]].create(null, b.content));
                if (1 === entries.length) {
                    entries.push(schema.nodes.descriptionDetails.create());
                }
                if (dispatch) {
                    tr.replaceWith(range.start, range.end, schema.nodes.descriptionList.create(null, entries));
                    // a single paragraph became the term: continue with its description
                    const pos = 1 === blocks.length ? range.start + 1 + entries[0].nodeSize + 1 : range.start + 2;
                    tr.setSelection(TextSelection.near(tr.doc.resolve(pos)));
                }
                return true;
            },
            /* Term ↔ description for the current entry */
            toggleDescriptionItem: () => ({state, tr, dispatch}) => {
                const {$from} = state.selection;
                if (!ITEMS.includes($from.parent.type.name)) {
                    return false;
                }
                if (dispatch) {
                    const other = 'descriptionTerm' === $from.parent.type.name ? 'descriptionDetails' : 'descriptionTerm';
                    tr.setNodeMarkup($from.before(), state.schema.nodes[other]);
                }
                return true;
            },
        };
    },

    addKeyboardShortcuts() {
        return {
            Enter: ({editor}) => {
                const {state, view} = editor;
                const {$from, empty} = state.selection;
                const name = $from.parent.type.name;
                if (!empty || !ITEMS.includes(name)) {
                    return false;
                }
                const {schema, tr} = state;
                const listDepth = $from.depth - 1;
                const list = $from.node(listDepth);
                if (0 === $from.parent.content.size && $from.index(listDepth) === list.childCount - 1) {
                    // empty last entry: leave the list with a paragraph after it
                    const listStart = $from.before(listDepth);
                    if (1 === list.childCount) {
                        tr.replaceWith(listStart, $from.after(listDepth), schema.nodes.paragraph.create());
                        tr.setSelection(TextSelection.create(tr.doc, listStart + 1));
                    } else {
                        tr.delete($from.before(), $from.after());
                        const after = tr.mapping.map($from.after(listDepth));
                        tr.insert(after, schema.nodes.paragraph.create());
                        tr.setSelection(TextSelection.create(tr.doc, after + 1));
                    }
                    view.dispatch(tr.scrollIntoView());
                    return true;
                }
                // the rest of the text moves into the next entry: term → description → term
                const next = 'descriptionTerm' === name ? 'descriptionDetails' : 'descriptionTerm';
                view.dispatch(tr.split($from.pos, 1, [{type: schema.nodes[next]}]).scrollIntoView());
                return true;
            },
            Tab: ({editor}) => ITEMS.includes(editor.state.selection.$from.parent.type.name) && editor.commands.toggleDescriptionItem(),
        };
    },
});
