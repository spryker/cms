/**
 * Copyright (c) 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

'use strict';

var summernote = require('ZedGuiEditorConfiguration');

/**
 * Puts the selected glossary key's translation into the translation field: through the rich-text editor when it
 * owns the field, otherwise by restarting Summernote with the content.
 *
 * @param {JQuery} translationField
 * @param {string} content
 *
 * @returns {void}
 */
function fillTranslationField(translationField, content) {
    var richTextEditor = window.SprykerRichTextEditor;

    if (richTextEditor && translationField.length && richTextEditor.writeHtml(translationField[0], content)) {
        return;
    }

    $(translationField).summernote('destroy');
    $(translationField).summernote(summernote.getConfig(content));
}

module.exports = {
    fillTranslationField: fillTranslationField,
};
