<?php

defined('_JEXEC') or die;

function fileVersion($file)
{
    return \sprintf('%x%x', \filemtime($file), \filesize($file));
}
