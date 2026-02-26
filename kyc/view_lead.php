<?php
require_once 'config/config.php';
require_once 'action.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conceptions India | Project Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="assets/css/leads.css" rel="stylesheet">
</head>
<body>
<div class="view-dossier">
    <div class="view-header">
        <a href="leads.php" class="back-btn">←</a>
        <span class="brand-name">CONCEPTIONS INDIA</span>
    </div>

    <div class="project-identity">
        <div class="status-badge-new"><?= strtoupper(htmlspecialchars($row['status'])) ?></div>
        <h1><?= htmlspecialchars($row['project_name'] ?: 'Bespoke Project') ?></h1>
        <p class="client-meta"><?= htmlspecialchars($row['client_name']) ?> | <?= htmlspecialchars($row['project_location']) ?></p>
        
        <div class="contact-icons">
            <a href="tel:<?= $row['contact_no'] ?>" class="c-icon phone">📞</a>
            <a href="https://wa.me/91<?= preg_replace('/[^0-9]/', '', $row['contact_no']) ?>" class="c-icon wa">💬</a>
            <a href="mailto:<?= $row['email_id'] ?>" class="c-icon mail">✉️</a>
        </div>
    </div>

    <label class="section-label">PROJECT SPECIFICATIONS</label>
    <div class="info-tiles">
        <div class="tile highlight">
            <label>INVESTMENT RANGE</label>
            <div class="tile-val-lg">₹<?= htmlspecialchars($row['budget']) ?></div>
            <div class="tile-sub">SOURCE: <?= strtoupper(htmlspecialchars($row['referral'])) ?></div>
        </div>
        <div class="tile-group">
            <div class="tile">
                <label>PROPERTY TYPE</label>
                <div class="tile-val"><?= strtoupper(htmlspecialchars($row['property_type'])) ?></div>
            </div>
            <div class="tile">
                <label>BHK / AREA</label>
                <div class="tile-val"><?= htmlspecialchars($row['bhk_area']) ?></div>
            </div>
            <div class="tile">
                <label>WORK TYPE</label>
                <div class="tile-val"><?= strtoupper(htmlspecialchars($row['work_type'])) ?></div>
            </div>
            <div class="tile">
                <label>PURPOSE</label>
                <div class="tile-val"><?= strtoupper(htmlspecialchars($row['purpose'])) ?></div>
            </div>
        </div>
    </div>

    <label class="section-label">STRATEGIC TIMELINE</label>
    <div class="timeline-grid">
        <div class="time-box"><label>VISIT DATE</label><span><?= $row['visit_date'] ?></span></div>
        <div class="time-box"><label>START DATE</label><span><?= $row['start_date'] ?></span></div>
        <div class="time-box"><label>EXP. HANDOVER</label><span><?= $row['handover'] ?></span></div>
        <div class="time-box"><label>MOVE-IN</label><span><?= $row['move_in'] ?></span></div>
        <div class="time-box highlight-box"><label>HOUSE WARMING</label><span><?= $row['house_warming'] ?></span></div>
    </div>

    <div class="scope-section">
        <label class="section-label">DESIGN SCOPE & UNITS</label>
        <p class="scope-text"><strong>Units:</strong> <?= htmlspecialchars($row['units_req']) ?></p>
        <p class="scope-text"><?= nl2br(htmlspecialchars($row['scope'])) ?></p>
        
        <label class="section-label" style="margin-top:25px;">Q&A / SPECIFIC REQUIREMENTS</label>
        <p class="scope-text"><?= nl2br(htmlspecialchars($row['qna'])) ?></p>

        <label class="section-label" style="margin-top:25px;">INTERNAL FOLLOW-UP NOTE</label>
        <div class="note-box"><?= nl2br(htmlspecialchars($row['follow_up'])) ?></div>
    </div>

    <label class="section-label">PROJECT ASSETS</label>
    <div class="assets-grid">
        <?php if($row['recording_path']): ?>
            <div class="asset-card">
                <label>SITE RECORDING</label>
                <audio controls src="<?= $row['recording_path'] ?>"></audio>
            </div>
        <?php endif; ?>
        
        <div class="file-links">
            <?php if($row['floor_plan']): ?>
                <a href="<?= $row['floor_plan'] ?>" target="_blank" class="file-btn">📂 VIEW FLOOR PLAN</a>
            <?php endif; ?>
            <?php if($row['design_plan']): ?>
                <a href="<?= $row['design_plan'] ?>" target="_blank" class="file-btn">🖼️ REF. DESIGN</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="milestones-footer">
        <div class="milestone-box"><label>CLIENT DOB</label><div><?= $row['dob'] ?></div></div>
        <div class="milestone-box"><label>ANNIVERSARY</label><div><?= $row['anniversary_date'] ?></div></div>
    </div>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>