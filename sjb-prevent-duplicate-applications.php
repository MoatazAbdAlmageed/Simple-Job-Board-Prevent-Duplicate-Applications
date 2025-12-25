<?php

/**
 * Plugin Name: Simple Job Board – Prevent Duplicate Applications
 * Description: Prevents users from applying to the same job more than once using the same email address.
 * Version: 1.0.0
 * Author: Moataz
 * Requires Plugins: simple-job-board
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('sjb_uploaded_resume_validation', 'sjb_prevent_duplicate_applications');

function sjb_prevent_duplicate_applications()
{
    // Ensure we have the necessary data
    if (empty($_POST['job_id']) || empty($_POST['jobapp_email'])) {
        return;
    }

    $email  = sanitize_email($_POST['jobapp_email']);
    $job_id = intval($_POST['job_id']);

    $args = [
        'post_type'      => 'jobpost_applicants',
        'posts_per_page' => 1,
        'post_status'    => 'any',
        'post_parent'    => $job_id, // Match the job ID (parent post)
        'meta_query'     => [
            [
                'key'   => 'jobapp_email', // Standard meta key for email in SJB
                'value' => $email,
            ],
        ],
    ];

    $query = new WP_Query($args);

    if ($query->have_posts()) {
        $error_message = __('You have already applied for this job using this email address.', 'sjb-prevent-duplicate');

        // Return JSON response as SJB expects JSON
        $response = json_encode(['success' => false, 'error' => $error_message]);

        header('Content-Type: application/json');
        echo $response;
        wp_die();
    }
}
