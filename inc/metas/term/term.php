<?php

/**
 * Term Select Field
 * Allows selecting a taxonomy term from dropdown
 *
 * @author Duynv
 * @version 1.0
 */

namespace dMetas\metas\term;

use dMetas\metas\metaAbstract;

class term extends metaAbstract
{
    protected $taxonomy;

    public function __construct($var)
    {
        parent::__construct($var);
        $this->taxonomy = isset($var['taxonomy']) ? $var['taxonomy'] : 'category';
    }

    public function save($post_id)
    {
        if (!isset($_POST[$this->meta_key])) return;

        // Get data from form
        $val = intval($_POST[$this->meta_key]);

        // Save data to database
        $this->post_id = $post_id;
        $this->meta_value = $val;
        $this->set();
    }

    public function render($post_id)
    {
        // Get existing value from database
        $this->post_id = $post_id;
        $value = $this->get();

        // Get all terms from taxonomy
        $terms = get_terms(array(
            'taxonomy' => $this->taxonomy,
            'hide_empty' => false,
        ));

        // Display the form
        ?>
        <div class="dMetas_box">
            <label>
                <?php _e($this->label); ?>
            </label>
            <select name="<?php echo $this->meta_key; ?>" class="dMetas_field" style="width: 100%;">
                <option value="">-- Select <?php echo $this->label; ?> --</option>
                <?php if (!empty($terms) && !is_wp_error($terms)): ?>
                    <?php foreach ($terms as $term): ?>
                        <option value="<?php echo $term->term_id; ?>" <?php selected($value, $term->term_id); ?>>
                            <?php echo esc_html($term->name); ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>
        <?php
    }

    public function render_term($term_id, $context = 'edit')
    {
        $value = $this->get_term($term_id);

        // Get all terms from taxonomy
        $terms = get_terms(array(
            'taxonomy' => $this->taxonomy,
            'hide_empty' => false,
        ));

        if ($context == 'add') {
            // Add term form
            ?>
            <div class="form-field">
                <label for="<?php echo $this->meta_key; ?>"><?php _e($this->label); ?></label>
                <select id="<?php echo $this->meta_key; ?>" name="<?php echo $this->meta_key; ?>" class="dMetas_field">
                    <option value="">-- Select <?php echo $this->label; ?> --</option>
                    <?php if (!empty($terms) && !is_wp_error($terms)): ?>
                        <?php foreach ($terms as $term): ?>
                            <option value="<?php echo $term->term_id; ?>" <?php selected($value, $term->term_id); ?>>
                                <?php echo esc_html($term->name); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <?php
        } else {
            // Edit term form
            ?>
            <select name="<?php echo $this->meta_key; ?>" class="regular-text dMetas_field">
                <option value="">-- Select <?php echo $this->label; ?> --</option>
                <?php if (!empty($terms) && !is_wp_error($terms)): ?>
                    <?php foreach ($terms as $term): ?>
                        <option value="<?php echo $term->term_id; ?>" <?php selected($value, $term->term_id); ?>>
                            <?php echo esc_html($term->name); ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
            <?php
        }
    }

    public function save_term($term_id)
    {
        if (!isset($_POST[$this->meta_key])) return;
        $val = intval($_POST[$this->meta_key]);
        $this->set_term($term_id, $val);
    }
}
