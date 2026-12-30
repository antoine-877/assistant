<?php

test('markdown sanitizer has restrictive DOMPurify settings', function () {
    $source = file_get_contents(dirname(__DIR__, 2) . '/resources/js/lib/markdown.ts');

    expect($source)
        ->toContain('DOMPurify.sanitize')
        ->toContain('FORBID_TAGS')
        ->toContain("'img'")
        ->toContain("'script'")
        ->toContain('FORBID_ATTR')
        ->toContain('javascript')
        ->toContain('noopener noreferrer');
});
