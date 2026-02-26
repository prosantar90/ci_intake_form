<?php
require_once 'config/config.php';
require_once  'action.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conceptions India | Premium Intake</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css" >
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>
<body>
    <div class="luxury-container">
    <div class="logo-wrap">
        <img src="logo.png" alt="Conceptions India">
    </div>
    <h1>Project Intake Form</h1>
    <p class="subtitle">BESPOKE INTERIOR DESIGN INQUIRY</p>
   <form action="action.php" method="POST" enctype="multipart/form-data">
       <input type="hidden" name="id" value="<?= $row['id'] ?? '';?>">
    <div class="input-group">
        <label>FULL NAME</label>
        <input type="text" name="client_name" placeholder="Enter your name" value="<?= $row['client_name'] ?? '' ?>" required>
    </div>

    <div class="input-group">
        <label>CONTACT DETAILS</label>
        <input type="tel" name="contact_no" placeholder="Phone or Mobile" value="<?= $row['contact_no'] ?? '' ?>" required>
    </div>

    <div class="input-group">
        <label>EMAIL ID</label>
        <input type="email" name="email_id" placeholder="example@mail.com" value="<?= $row['email_id'] ?? '' ?>" required>
    </div>

    <div class="input-group">
        <label>PROJECT NAME</label>
        <input type="text" name="project_name" value="<?= $row['project_name'] ?? '' ?>" placeholder="Project Name">
    </div>

    <div class="input-group">
        <label>PROJECT LOCATION</label>
        <input type="text" name="project_location" value="<?= $row['project_location'] ?? '' ?>" required placeholder="Project Location">
    </div>

    <div class="selection-section">
        <label>PROPERTY TYPE</label>
        <div class="grid-layout">
           <input type="radio" name="prop_type" id="apt" value="Apartment" <?= (($row['property_type'] ?? '') == 'Apartment') ? 'checked' : '' ?>>
<label for="apt" class="grid-item">APARTMENT</label>

<input type="radio" name="prop_type" id="villa" value="Villa" <?= (($row['property_type'] ?? '') == 'Villa') ? 'checked' : '' ?>>
<label for="villa" class="grid-item">VILLA</label>

<input type="radio" name="prop_type" id="house" value="Ind. House" <?= (($row['property_type'] ?? '') == 'Ind. House') ? 'checked' : '' ?>>
<label for="house" class="grid-item">IND. HOUSE</label>

<input type="radio" name="prop_type" id="other" value="Other" <?= (($row['property_type'] ?? '') == 'Other') ? 'checked' : '' ?>>
<label for="other" class="grid-item">OTHER</label>
        </div>
    </div>

    <div class="input-group">
        <label>BHK/AREA</label>
        <input type="text" name="bhk_area" value="<?= $row['bhk_area'] ?? '' ?>" placeholder="eg. 1BHK , 2BHK">
    </div>

    <div class="grid-layout">
        <div class="input-group no-border">
            <label>DATE OF BIRTH</label>
            <input type="date" name="dob" value="<?= $row['dob'] ?? '' ?>" placeholder="DOB">
        </div>
        <div class="input-group no-border">
            <label>ANNIVERSARY DATE</label>
            <input type="date" name="anniver_date" value="<?= $row['anniversary_date'] ?? '' ?>" placeholder="DD MM, YYYY">
        </div>
    </div>

    <div class="grid-layout">
        <div class="input-group no-border">
            <label>DATE OF VISIT</label>
            <input type="date" name="visit_date" value="<?= $row['visit_date'] ?? '' ?>" placeholder="DD MM, YYYY">
        </div>
        <div class="input-group no-border">
            <label>UNITS REQUIRED</label>
            <input type="text" name="units_req" value="<?= $row['units_req'] ?? '' ?>" placeholder="Ex: 3BHK">
        </div>
    </div>

    <div class="input-group">
        <label>HOW DID YOU HEAR ABOUT US?</label>
        <input type="text" name="referral" value="<?= $row['referral'] ?? '' ?>" placeholder="Source">
    </div>

    <div class="input-group">
        <label>PROJECT SCOPE</label>
        <textarea name="scope" placeholder="Tell us about your space..."><?= $row['scope'] ?? '' ?></textarea>
    </div>

    <div class="input-group">
        <label>TYPE OF WORK</label>
        <div class="grid-layout">
            <?php ?>
            <input type="radio" name="work_type" id="newhome" value="New Home" <?= (($row['work_type'] ?? '') == 'New Home') ? 'checked' : '' ?>>
            <label for="newhome" class="grid-item">NEW HOME</label>

            <input type="radio" name="work_type" id="renovation" value="renovation" <?= (($row['work_type'] ?? '') == 'renovation') ? 'checked' : '' ?>>
            <label for="renovation" class="grid-item">RENOVATION</label>
        </div>
    </div>

    <div class="selection-section">
        <label>INVESTMENT RANGE</label>
        <div class="grid-layout">
            <input type="radio" name="budget" id="b1" value="7-15L" <?= (($row['budget'] ?? '') == '7-15L') ? 'checked' : '' ?>>
            <label for="b1" class="grid-item">7 - 15L</label>

            <input type="radio" name="budget" id="b2" value="15-20L" <?= (($row['budget'] ?? '') == '15-20L') ? 'checked' : '' ?>>
            <label for="b2" class="grid-item">15 - 20L</label>

            <input type="radio" name="budget" id="b3" value="20L+ Luxury" <?= (($row['budget'] ?? '') == '20L+ Luxury') ? 'checked' : '' ?>>
            <label for="b3" class="grid-item">20L+ LUXURY</label>
        </div>
    </div>
    
    <div class="input-group">
                <label>PROPERTY IS FOR</label>
                <div class="grid-layout">
                    <input type="radio" name="purpose" id="self" value="Self" <?= (($row['purpose'] ?? '') == 'Self') ? 'checked' : '' ?>>
                    <label for="self" class="grid-item">SELF</label>

                    <input type="radio" name="purpose" id="rental" value="Rental" <?= (($row['purpose'] ?? '') == 'Rental') ? 'checked' : '' ?>>
                    <label for="rental" class="grid-item">Rental</label>
                </div>
            </div>

    <div class="grid-layout">
        <div class="input-group no-border">
            <label>Expected Start Date:</label>
            <input type="date" name="start_date" value="<?= $row['start_date'] ?? '' ?>" placeholder="DD MM, YYYY">
        </div>
        <div class="input-group no-border">
            <label>Expected Handover Timeline</label>
            <input type="date" name="handover" value="<?= $row['handover'] ?? '' ?>" placeholder="DD MM, YYYY">
        </div>
    </div>

    <div class="input-group">
        <label>MOVE - IN DATE</label>
        <input type="date" name="move_in" value="<?= $row['move_in'] ?? '' ?>" placeholder="DD MM, YYYY">
    </div>

    <div class="input-group">
        <label>HOUSE WARMING DATE</label>
        <input type="date" name="house_warming" value="<?= $row['house_warming'] ?? '' ?>" placeholder="DD MM, YYYY">
    </div>

    <div class="input-group">
        <label>FOLLOW-UP NOTE</label>
        <textarea name="follow_up" placeholder="Internal notes..."><?= $row['follow_up'] ?? '' ?></textarea>
    </div>

    <div class="input-group">
        <label>QNA</label>
        <textarea name="qna" placeholder="Specific questions or answers..."><?= $row['qna'] ?? '' ?></textarea>
    </div>

<div class="input-group">
    <label>RECORDING</label>
    <?php if(!empty($row['recording_path'])): ?>
        <p style="font-size: 11px; color: #888; margin-top: 5px;">Current: <?= basename($row['recording_path']) ?></p>
    <?php endif; ?>
    <input type="file" name="rec" id="rec" class="luxury-file-input">
</div>

<div class="input-group">
    <label>FLOOR PLAN</label>
    <?php if(!empty($row['floor_plan'])): ?>
        <p style="font-size: 11px; color: #888; margin-top: 5px;">Current: <?= basename($row['floor_plan']) ?></p>
    <?php endif; ?>
    <input type="file" name="flr_plan" id="flr_plan" class="luxury-file-input">
</div>

<div class="input-group">
    <label>REF. DESIGN</label>
    <?php if(!empty($row['design_plan'])): ?>
        <p style="font-size: 11px; color: #888; margin-top: 5px;">Current: <?= basename($row['design_plan']) ?></p>
    <?php endif; ?>
    <input type="file" name="ref_design" id="ref_design" class="luxury-file-input">
</div>
        <?php if($ld_update == true){?>
    <button type="submit" name="update_design" class="submit-btn">UPDATE DESIGN BRIEF</button>
        <?php } else{?>
        <button type="submit" name="log_design" class="submit-btn">LOG DESIGN BRIEF</button>
        <?php }?>
</form>

    
    <button onclick="window.location.href='leads.php'" class="submit-btn">View Leads</button>
</div>

<script>
    flatpickr("input[name='dob'], input[name='anniver_date']", {
        altInput: true,
        altFormat: "j F, Y",
        allowInput: true,
    });
    // Date fields that should allow future dates only
    flatpickr("input[name='visit_date'], input[name='start_date'], input[name='handover'], input[name='move_in'], input[name='house_warming']", {
        altInput: true,
        altFormat: "j F, Y",
        minDate: "today",
        allowInput: true
    });
</script>
</body>
</html>