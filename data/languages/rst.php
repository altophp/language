<?php

declare(strict_types=1);

/*
 * This file is part of the ALTO library.
 *
 * © 2026-present Simon André
 *
 * For full copyright and license information, please see
 * the LICENSE file distributed with this source code.
 */

use Alto\Language\BlockStyle;
use Alto\Language\CodeMarkers;
use Alto\Language\IndentStyle;
use Alto\Language\Language;
use Alto\Language\LanguageType;

return new Language(
    name: 'reStructuredText',
    slug: 'rst',
    type: LanguageType::Prose,
    extensions: ['.rst', '.rest'],
    aliases: ['rst', 'restructuredtext'],
    year: 2002,
    markers: new CodeMarkers(
        lineComments: ['..'],
        stringDelimiters: [],
        typicalHeaders: ['.. '],
        blockStyle: BlockStyle::Indentation,
        defaultIndentation: 3,
        indentStyle: IndentStyle::Spaces,
    ),
);
