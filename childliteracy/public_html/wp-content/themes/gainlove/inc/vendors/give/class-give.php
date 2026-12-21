<?php

if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('Gainlove_Give')) :


    class Gainlove_Give {

        static $instance;


        /**
         * @return Gainlove_Give
         */
        public static function getInstance() {
            if (!isset(self::$instance) && !(self::$instance instanceof Gainlove_Give)) {
                self::$instance = new Gainlove_Give();
            }

            return self::$instance;
        }

        /**
         * Setup class.
         *
         * @since 1.0
         *
         */
        public function __construct() {
            add_filter('give_get_option_css', array($this, 'give_get_option_css'));
            add_action('after_setup_theme', array($this, 'after_setup_theme'));
        }

        /**
         * @return void
         */
        public function after_setup_theme() {
            add_theme_support('give');
        }

        /**
         * @return void
         */
        public function give_get_option_css() {
            return false;
        }

    }
endif;

Gainlove_Give::getInstance();