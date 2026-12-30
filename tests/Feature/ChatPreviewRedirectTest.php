<?php

test('the previous chat preview path redirects to the chat', function () {
    $this->get('/apercu-chat')->assertRedirect('/chat');
});
