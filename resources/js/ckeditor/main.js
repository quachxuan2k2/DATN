import { Alignment } from '@ckeditor/ckeditor5-alignment';
import { Autoformat } from "@ckeditor/ckeditor5-autoformat";
import { Bold, Code, Italic, Strikethrough, Subscript, Superscript, Underline } from "@ckeditor/ckeditor5-basic-styles";
import { BlockQuote } from "@ckeditor/ckeditor5-block-quote";
import { Clipboard } from '@ckeditor/ckeditor5-clipboard';
import { ClassicEditor as ClassicEditorBase } from "@ckeditor/ckeditor5-editor-classic";
import { Essentials } from "@ckeditor/ckeditor5-essentials";
import { Heading } from "@ckeditor/ckeditor5-heading";
import { HtmlEmbed } from '@ckeditor/ckeditor5-html-embed';
import { GeneralHtmlSupport } from '@ckeditor/ckeditor5-html-support';
import {
    Image,
    ImageBlock,
    ImageBlockEditing,
    ImageCaption,
    ImageResize,
    ImageStyle,
    ImageStyleEditing,
    ImageStyleUI,
    ImageToolbar,
    ImageUpload
} from "@ckeditor/ckeditor5-image";
import { Link, LinkImage } from "@ckeditor/ckeditor5-link";
import { List } from "@ckeditor/ckeditor5-list";
import { Paragraph } from "@ckeditor/ckeditor5-paragraph";
import { ShowBlocks } from '@ckeditor/ckeditor5-show-blocks';
import { SourceEditing } from '@ckeditor/ckeditor5-source-editing';
import { Table, TableToolbar } from "@ckeditor/ckeditor5-table";
import { SimpleUploadAdapter } from "@ckeditor/ckeditor5-upload";


// import FileUpload from './plugins/fileupload';
// import SimpleFileUploadAdapter from './plugins/simplefileuploadadapter';


import Plugin from '@ckeditor/ckeditor5-core/src/plugin';
import ButtonView from '@ckeditor/ckeditor5-ui/src/button/buttonview';

export default class ClassicEditor extends ClassicEditorBase {}

class MediaPicker extends Plugin {
    init() {
        const editor = this.editor;
        // The button must be registered among the UI components of the editor
        // to be displayed in the toolbar.
        editor.ui.componentFactory.add( 'mediaPicker', () => {
            // The button will be an instance of ButtonView.
            const button = new ButtonView();

            button.set( {
                label: 'Chọn phương tiện',
                withText: true
            } );

            button.on( 'execute', () => {
                editor.fire( 'openMediaPicker' );
            } );

            return button;
        } );
    }
}

ClassicEditor.defaultConfig = {
    plugins: [
        MediaPicker,
        // FileUpload,
        // SimpleFileUploadAdapter,
        Clipboard,
        ShowBlocks, Alignment, GeneralHtmlSupport,
        SourceEditing, HtmlEmbed,
        Image, ImageToolbar, ImageCaption, ImageStyle, ImageResize, ImageBlock,
        LinkImage, ImageUpload,
        SimpleUploadAdapter,
        Essentials, Autoformat,
        Bold, Code, Italic, Strikethrough, Subscript, Superscript, Underline,
        BlockQuote,
        Heading, Link, List,
        Paragraph, Table, TableToolbar,ImageStyleEditing, ImageStyleUI, ImageBlockEditing
    ],
    htmlSupport: {
        allow: [
            {
                name: /.*/,
                attributes: true,
                classes: true,
                styles: true,
            },
        ],
    },
    toolbar: {
        items: [
            "sourceEditing",
            'showBlocks',
            "|",
            "alignment", // Displaying the proper UI element in the toolbar.
            "heading",
            "|",
            "bold",
            "italic",
            "link",
            'underline',
            'strikethrough',
            'subscript',
            'superscript',
            "bulletedList",
            "numberedList",
            "|",
            "outdent",
            "indent",
            "|",
            "imageUpload",
            "blockQuote",
            "insertTable",
            "mediaEmbed",
            "undo",
            "redo",
            "linkImage",
            "|",
            "htmlEmbed",
            'mediaPicker'
        ],
        shouldNotGroupWhenFull: true,
    },
    image: {
        styles:['alignLeft', 'alignCenter', 'alignRight'],
        toolbar:[
            'imageStyle:alignLeft','imageStyle:alignCenter','imageStyle:alignRight',
        ]
    },
    table: {
        contentToolbar: ["tableColumn", "tableRow", "mergeTableCells"],
    },
    language: "en",
};

window.ClassicEditor = ClassicEditor;
