<?php
function config(string $key): mixed { return $GLOBALS['config'][$key] ?? null; }
