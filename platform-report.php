<?php
/**
 * GILT EDGE ARCHITECTS — EXECUTIVE PLATFORM & TECHNICAL HANDOVER REPORT
 * Serves the interactive executive report presentation.
 */

require_once __DIR__ . '/config/database.php';

// Render the standalone executive report HTML
readfile(__DIR__ . '/executive-report.html');
exit();
