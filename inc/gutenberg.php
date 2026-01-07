<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;
use Carbon_Fields\Block;


// -----------------------------
// Register Gutenberg Blocks
// -----------------------------
add_action('carbon_fields_register_fields', function () {

 Container::make('theme_options', 'Header Options')
        ->set_icon('dashicons-admin-generic') // optional
        ->add_fields(array(
            Field::make('image', 'site_logo', 'Site Logo'),
            Field::make('text', 'button_text', 'Button Text'),
            Field::make('text', 'button_link', 'Button Link'),
        ));








          Block::make('Hero Section')
        ->add_fields([
            Field::make('image', 'bg_image', 'Background Image')
                ->set_help_text('Hero background image'),

            Field::make('text', 'heading', 'Main Heading')
                ->set_default_value('Delivering Industrial Cleaning with Experience, Quality, and Expertise.'),

            Field::make('textarea', 'description', 'Description')
                ->set_default_value('TnT High Pressure Waterworks Ltd. delivers industry-leading high-pressure cleaning, chemical cleaning, vacuum services and more.'),

            Field::make('text', 'btn_one_text', 'Button One Text')
                ->set_default_value('REQUEST A QUOTE'),

            Field::make('text', 'btn_one_link', 'Button One Link')
                ->set_default_value('#'),

            Field::make('text', 'btn_two_text', 'Button Two Text')
                ->set_default_value('EXPLORE SERVICES'),

            Field::make('text', 'btn_two_link', 'Button Two Link')
                ->set_default_value('#'),
        ])
        ->set_render_callback(function ($fields, $attributes, $inner_blocks) {
            set_query_var('fields', $fields);
            get_template_part('components/home/hero');

        });
    // -----------------------------
    // Legal Solutions Section
    // -----------------------------
    Block::make('Legal Solutions Section')
        ->add_fields([
            Field::make('text', 'lead_text', 'Lead Text')
                ->set_help_text('Use <br> for line breaks if needed'),
        ])
        ->set_render_callback(function ($fields, $attributes, $inner_blocks) {
            set_query_var('lead_text', $fields['lead_text'] ?? '');
            get_template_part('components/home/legal-solution');
        });

});
