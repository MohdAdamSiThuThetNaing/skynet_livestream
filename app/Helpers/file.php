<?php

function default_image(): string
{
    return 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
}

function optional_image($url)
{
    return empty($url) ? default_image() : $url;
}


