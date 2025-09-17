<?php
if (!defined('ABSPATH')) exit;

class Skin_Quiz_Public {
    public function __construct() {
        add_shortcode('skin_quiz_form', array($this, 'render_quiz_form'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('wp_ajax_skin_quiz_submit', array($this, 'ajax_submit'));
        add_action('wp_ajax_nopriv_skin_quiz_submit', array($this, 'ajax_submit'));
    }
    public function enqueue_scripts() {
        wp_enqueue_style('skin-quiz-design-system', plugin_dir_url(__FILE__) . '../public/css/design-system.css', array(), '1.8.0');
        wp_enqueue_style('skin-quiz-style', plugin_dir_url(__FILE__) . '../public/css/quiz-style.css', array('skin-quiz-design-system'), '1.8.0');
        wp_enqueue_script('skin-quiz-script', plugin_dir_url(__FILE__) . '../public/js/quiz-script.js', array('jquery'), '1.8.0', true);
        $options = get_option('skin_quiz_options', array('enable_random_test' => 1, 'enable_bulk_test' => 1, 'enable_random_questions' => 1));
        wp_localize_script('skin-quiz-script', 'skinQuizData', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'enableRandomTest' => $options['enable_random_test'],
            'enableRandomQuestions' => $options['enable_random_questions'],
            'enableBulkTest' => $options['enable_bulk_test']
        ));
    }
    public function render_quiz_form($atts) {
        ob_start();
        echo '<div id="skin-quiz-app"></div>';
        return ob_get_clean();
    }
    public function ajax_submit() {
        global $wpdb;
        $table = $wpdb->prefix . 'skin_quiz_results';
        $info = isset($_POST['info']) ? $_POST['info'] : [];
        $answers = isset($_POST['answers']) ? $_POST['answers'] : [];
        $scores = isset($_POST['scores']) ? $_POST['scores'] : [];
        $ospType = isset($_POST['ospType']) ? sanitize_text_field($_POST['ospType']) : '';
        $wpdb->insert($table, array(
            'name' => isset($info['name']) ? sanitize_text_field($info['name']) : '',
            'email' => isset($info['email']) ? sanitize_email($info['email']) : '',
            'phone' => isset($info['phone']) ? sanitize_text_field($info['phone']) : '',
            'gender' => isset($info['gender']) ? sanitize_text_field($info['gender']) : '',
            'age' => isset($info['age']) ? sanitize_text_field($info['age']) : '',
            'location' => isset($info['location']) ? sanitize_text_field($info['location']) : '',
            'occupation' => isset($info['occupation']) ? sanitize_text_field($info['occupation']) : '',
            'income_level' => isset($info['income_level']) ? sanitize_text_field($info['income_level']) : '',
            'source' => isset($info['source']) ? sanitize_text_field($info['source']) : '',

            'skin_concerns' => isset($info['skin_concerns']) ? wp_json_encode($info['skin_concerns']) : '',
            'o_score' => isset($scores['O']) ? intval($scores['O']) : 0,
            's_score' => isset($scores['S']) ? intval($scores['S']) : 0,
            'p_score' => isset($scores['P']) ? intval($scores['P']) : 0,
            't_score' => isset($scores['T']) ? intval($scores['T']) : 0,
            'final_type' => $ospType,
            'answers_json' => wp_json_encode($answers),
            'created_at' => current_time('mysql', 1)
        ));
        wp_send_json_success(['id'=>$wpdb->insert_id]);
    }
}
new Skin_Quiz_Public(); 