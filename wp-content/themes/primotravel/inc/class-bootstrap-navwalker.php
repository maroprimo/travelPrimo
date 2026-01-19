<?php
class Bootstrap_NavWalker extends Walker_Nav_Menu {

  public function start_lvl(&$output, $depth = 0, $args = null) {
    $indent = str_repeat("\t", $depth);
    $output .= "\n$indent<ul class=\"dropdown-menu\">\n";
  }

public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {

  $indent = ($depth) ? str_repeat("\t", $depth) : '';

  $classes = empty($item->classes) ? [] : (array) $item->classes;
  $has_children = in_array('menu-item-has-children', $classes);

  $classes[] = 'nav-item';
  if ($has_children) {
    $classes[] = 'dropdown';
  }

  $class_names = implode(' ', $classes);
  $output .= $indent . '<li class="' . esc_attr($class_names) . '">';

  // Lien PRINCIPAL (cliquable)
  $atts  = ' class="nav-link"';
  $atts .= ' href="' . esc_url($item->url) . '"';

  $output .= '<a' . $atts . '>';
  $output .= esc_html($item->title);
  $output .= '</a>';
}

  public function end_el(&$output, $item, $depth = 0, $args = null) {
    $output .= "</li>\n";
  }
}
