<?php
if (!defined('ABSPATH')) exit;

/**
 * A Page Components row value, or $default when the row leaves it empty.
 * Unlike the parent's nera_component_field() it never reads a legacy page field,
 * so clearing a value in the row gives the layout's default.
 *
 * @param array  $args    Component args; the row arrives as $args['acf_row'].
 * @param string $key     Row sub-field name.
 * @param mixed  $default Value for a missing, null or '' row value.
 * @return mixed
 */
function taxi_comps_row_field(array $args, string $key, $default = null) {
    $value = $args['acf_row'][$key] ?? null;
    return ($value === null || $value === '') ? $default : $value;
}
