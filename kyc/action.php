<?php
require_once 'config/config.php';
if (isset($_POST['log_design'])) {
    
    // 2. Handle File Upload (Recording)
    $recording_path = "";
    if (isset($_FILES['rec']) && $_FILES['rec']['error'] == 0) {
        $target_dir = "uploads/";
        $file_ext = pathinfo($_FILES["rec"]["name"], PATHINFO_EXTENSION);
        $file_name = "REC_" . time() . "." . $file_ext;
        $recording_path = $target_dir . $file_name;
        move_uploaded_file($_FILES["rec"]["tmp_name"], $recording_path);
    }
    $floor_plan_path = "";
    if (isset($_FILES['flr_plan']) && $_FILES['flr_plan']['error'] == 0) {
        $file_ext = pathinfo($_FILES["flr_plan"]["name"], PATHINFO_EXTENSION);
        $file_name = "FLR_" . time() . "." . $file_ext;
        $floor_plan_path = $target_dir . $file_name;
        move_uploaded_file($_FILES["flr_plan"]["tmp_name"], $floor_plan_path);
    }
    
    // ================== REF DESIGN ==================
    $ref_design_path = "";
    if (isset($_FILES['ref_design']) && $_FILES['ref_design']['error'] == 0) {
        $file_ext = pathinfo($_FILES["ref_design"]["name"], PATHINFO_EXTENSION);
        $file_name = "REF_" . time() . "." . $file_ext;
        $ref_design_path = $target_dir . $file_name;
        move_uploaded_file($_FILES["ref_design"]["tmp_name"], $ref_design_path);
    }

    // 3. Prepare Data
    $client_name = $_POST['client_name'];
    $contact_no = $_POST['contact_no'];
    $email_id = $_POST['email_id'];
    $project_name = $_POST['project_name'];
    $project_location = $_POST['project_location'];
    $prop_type = isset($_POST['prop_type']) ? $_POST['prop_type'] : "Not Selected";
    $bhk_area = $_POST['bhk_area'];
    $dob = $_POST['dob'];
    $anniver_date = $_POST['anniver_date'];
    $visit_date = $_POST['visit_date'];
    $referral = $_POST['referral'];
    $scope = $_POST['scope'];
    $units_req = $_POST['units_req'];
    $work_type = $_POST['work_type'] ?? '';
    $budget = $_POST['budget'] ?? '';
    $purpose = $_POST['purpose'] ?? '';
    $start_date = $_POST['start_date'];
    $handover = $_POST['handover'];
    $move_in = $_POST['move_in'];
    $house_warming = $_POST['house_warming'];
    $follow_up = $_POST['follow_up'];
    $qna = $_POST['qna'];
    // 4. Save to SQL Server (MySQL)
    $stmt = $conn->prepare("INSERT INTO kyc_submissions (client_name, contact_no, email_id, project_name, project_location, property_type, bhk_area, dob, anniversary_date, visit_date, referral, scope, units_req, work_type, budget, purpose, start_date, handover, move_in, house_warming, follow_up, qna, recording_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("sssssssssssssssssssssss", $client_name, $contact_no, $email_id, $project_name, $project_location, $prop_type, $bhk_area, $dob, $anniver_date, $visit_date, $referral, $scope, $units_req, $work_type, $budget, $purpose, $start_date, $handover, $move_in, $house_warming, $follow_up, $qna, $recording_path);

  if ($stmt->execute()) {

    $to = "pros.marketing.conceptionsindia@gmail.com, info@conceptionsindia.com, businesshead.conceptionsindia@gmail.com,ceo@conceptionsindia.com";
    $subject = "New Project Intake Submission: $client_name";

    // ===== FULL EMAIL CONTENT =====
    $email_content = "
   <html>
<head>
<meta charset='UTF-8'>
</head>
<body style='margin:0;padding:0;background-color:#f4f4f4;font-family:Arial,Helvetica,sans-serif;'>

<table width='100%' cellpadding='0' cellspacing='0' style='background:#f4f4f4;padding:30px 0;'>
<tr>
<td align='center'>

<table width='650' cellpadding='0' cellspacing='0' style='background:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 5px 20px rgba(0,0,0,0.08);'>

<!-- HEADER -->
<tr>
<td style='background:#111111;padding:25px 30px;text-align:center;'>
    <h2 style='margin:0;color:#d4af37;font-weight:600;letter-spacing:1px;'>
        New Project Intake 
    </h2>
    <p style='margin:8px 0 0;color:#cccccc;font-size:13px;'>
        Conceptions India – Premium Interior Dossier
    </p>
</td>
</tr>

<!-- BODY -->
<tr>
<td style='padding:30px;'>

<table width='100%' cellpadding='8' cellspacing='0' style='font-size:14px;color:#333;'>

<tr><td width='35%'><strong>Client Name</strong></td><td>$client_name</td></tr>
<tr><td><strong>Contact No</strong></td><td>$contact_no</td></tr>
<tr><td><strong>Email</strong></td><td>$email_id</td></tr>
<tr><td><strong>Project Name</strong></td><td>$project_name</td></tr>
<tr><td><strong>Project Location</strong></td><td>$project_location</td></tr>
<tr><td><strong>Property Type</strong></td><td>$prop_type</td></tr>
<tr><td><strong>BHK / Area</strong></td><td>$bhk_area</td></tr>
<tr><td><strong>Date of Birth</strong></td><td>$dob</td></tr>
<tr><td><strong>Anniversary</strong></td><td>$anniver_date</td></tr>
<tr><td><strong>Date of Visit</strong></td><td>$visit_date</td></tr>
<tr><td><strong>Referral Source</strong></td><td>$referral</td></tr>
<tr><td><strong>Units Required</strong></td><td>$units_req</td></tr>
<tr><td><strong>Work Type</strong></td><td>$work_type</td></tr>
<tr><td><strong>Investment Range</strong></td><td>$budget</td></tr>
<tr><td><strong>Property Purpose</strong></td><td>$purpose</td></tr>
<tr><td><strong>Expected Start</strong></td><td>$start_date</td></tr>
<tr><td><strong>Expected Handover</strong></td><td>$handover</td></tr>
<tr><td><strong>Move-In Date</strong></td><td>$move_in</td></tr>
<tr><td><strong>House Warming</strong></td><td>$house_warming</td></tr>

</table>

<!-- SCOPE SECTION -->
<div style='margin-top:25px;padding:20px;background:#fafafa;border-left:4px solid #d4af37;border-radius:4px;'>
    <strong>Project Scope</strong>
    <p style='margin:10px 0 0;color:#555;'>$scope</p>
</div>

<!-- FOLLOW UP -->
<div style='margin-top:20px;padding:20px;background:#fafafa;border-left:4px solid #d4af37;border-radius:4px;'>
    <strong>Follow Up Notes</strong>
    <p style='margin:10px 0 0;color:#555;'>$follow_up</p>
</div>

<!-- QNA -->
<div style='margin-top:20px;padding:20px;background:#fafafa;border-left:4px solid #d4af37;border-radius:4px;'>
    <strong>Q & A</strong>
    <p style='margin:10px 0 0;color:#555;'>$qna</p>
</div>

<p style='margin-top:30px;font-size:12px;color:#888;text-align:center;'>
    This lead has been automatically generated from the Conceptions India Intake form.
</p>

</td>
</tr>

<!-- FOOTER -->
<tr>
<td style='background:#111111;padding:15px;text-align:center;color:#999;font-size:12px;'>
© " . date('Y') . " Conceptions India. All Rights Reserved.
</td>
</tr>

</table>

</td>
</tr>
</table>

</body>
</html>
    ";

    // ===== ATTACHMENT HANDLING =====
    $separator = md5(time());
    $eol = "\r\n";

    $headers = "From: sales@conceptionsindia.in" . $eol;
    $headers .= "MIME-Version: 1.0" . $eol;
    $headers .= "Content-Type: multipart/mixed; boundary=\"" . $separator . "\"" . $eol;

    $body = "--" . $separator . $eol;
    $body .= "Content-Type: text/html; charset=\"UTF-8\"" . $eol;
    $body .= "Content-Transfer-Encoding: 7bit" . $eol . $eol;
    $body .= $email_content . $eol;

    // Attach file if exists
    if (!empty($recording_path) && file_exists($recording_path)) {
        $file_content = chunk_split(base64_encode(file_get_contents($recording_path)));
        $file_name = basename($recording_path);
        $body .= "--" . $separator . $eol;
        $body .= "Content-Type: application/octet-stream; name=\"" . $file_name . "\"" . $eol;
        $body .= "Content-Transfer-Encoding: base64" . $eol;
        $body .= "Content-Disposition: attachment; filename=\"" . $file_name . "\"" . $eol . $eol;
        $body .= $file_content . $eol;
    }
    
    if (!empty($floor_plan_path) && file_exists($floor_plan_path)) {
    $file_content = chunk_split(base64_encode(file_get_contents($floor_plan_path)));
    $file_name = basename($floor_plan_path);

    $body .= "--" . $separator . $eol;
    $body .= "Content-Type: application/octet-stream; name=\"" . $file_name . "\"" . $eol;
    $body .= "Content-Transfer-Encoding: base64" . $eol;
    $body .= "Content-Disposition: attachment; filename=\"" . $file_name . "\"" . $eol . $eol;
    $body .= $file_content . $eol;
    }
    
    
    /* ================== REF DESIGN ================== */
    if (!empty($ref_design_path) && file_exists($ref_design_path)) {
        $file_content = chunk_split(base64_encode(file_get_contents($ref_design_path)));
        $file_name = basename($ref_design_path);
    
        $body .= "--" . $separator . $eol;
        $body .= "Content-Type: application/octet-stream; name=\"" . $file_name . "\"" . $eol;
        $body .= "Content-Transfer-Encoding: base64" . $eol;
        $body .= "Content-Disposition: attachment; filename=\"" . $file_name . "\"" . $eol . $eol;
        $body .= $file_content . $eol;
    }


    $body .= "--" . $separator . "--";
    mail($to, $subject, $body, $headers);
    echo "<script>alert('Data Saved, Email Sent with Attachment!');</script>";

} else {
    echo "Error: " . $stmt->error;
}
    $stmt->close();
}


if (isset($_POST['update_design'])) {
    $id = (int)$_POST['id'];
    $target_dir = "uploads/";

    // 1. Fetch current data to preserve old files if new ones aren't uploaded
    $current_stmt = $conn->prepare("SELECT recording_path, floor_plan, design_plan FROM kyc_submissions WHERE id = ?");
    $current_stmt->bind_param("i", $id);
    $current_stmt->execute();
    $current_files = $current_stmt->get_result()->fetch_assoc();

    // 2. Handle File Updates (Only replace if new file is provided)
    $recording_path = $_FILES['rec']['error'] == 0 ? $target_dir . "REC_" . time() . "_" . $_FILES["rec"]["name"] : $current_files['recording_path'];
    if ($_FILES['rec']['error'] == 0) move_uploaded_file($_FILES["rec"]["tmp_name"], $recording_path);

    $floor_plan_path = $_FILES['flr_plan']['error'] == 0 ? $target_dir . "FLR_" . time() . "_" . $_FILES["flr_plan"]["name"] : $current_files['floor_plan'];
    if ($_FILES['flr_plan']['error'] == 0) move_uploaded_file($_FILES["flr_plan"]["tmp_name"], $floor_plan_path);

    $ref_design_path = $_FILES['ref_design']['error'] == 0 ? $target_dir . "REF_" . time() . "_" . $_FILES["ref_design"]["name"] : $current_files['design_plan'];
    if ($_FILES['ref_design']['error'] == 0) move_uploaded_file($_FILES["ref_design"]["tmp_name"], $ref_design_path);

    // 3. Prepare Data
    $client_name = $_POST['client_name'];
    $contact_no = $_POST['contact_no'];
    $email_id = $_POST['email_id'];
    $project_name = $_POST['project_name'];
    $project_location = $_POST['project_location'];
    $prop_type = $_POST['prop_type'] ?? 'Not Selected';
    $bhk_area = $_POST['bhk_area'];
    $dob = !empty($_POST['dob']) ? $_POST['dob'] : NULL;
    $anniver_date = !empty($_POST['anniver_date']) ? $_POST['anniver_date'] : NULL;
    $visit_date = !empty($_POST['visit_date']) ? $_POST['visit_date'] : NULL;
    $referral = $_POST['referral'];
    $scope = $_POST['scope'];
    $units_req = $_POST['units_req'];
    $work_type = $_POST['work_type'] ?? '';
    $budget = $_POST['budget'] ?? '';
    $purpose = $_POST['purpose'] ?? '';
    $start_date = !empty($_POST['start_date']) ? $_POST['start_date'] : NULL;
    $handover = $_POST['handover'];
    $move_in = !empty($_POST['move_in']) ? $_POST['move_in'] : NULL;
    $house_warming = !empty($_POST['house_warming']) ? $_POST['house_warming'] : NULL;
    $follow_up = $_POST['follow_up'];
    $qna = $_POST['qna'];
    $status = $_POST['status'] ?? 'Pending';

    // 4. Secure UPDATE Query
    $sql = "UPDATE kyc_submissions SET 
            client_name=?, contact_no=?, email_id=?, project_name=?, project_location=?, 
            property_type=?, bhk_area=?, dob=?, anniversary_date=?, visit_date=?, 
            referral=?, scope=?, units_req=?, work_type=?, budget=?, 
            purpose=?, start_date=?, handover=?, move_in=?, house_warming=?, 
            follow_up=?, qna=?, recording_path=?, floor_plan=?, design_plan=?, status=? 
            WHERE id=?";

    $stmt = $conn->prepare($sql);
    
    // 26 strings + 1 integer for ID
    $stmt->bind_param(
        "ssssssssssssssssssssssssssi", 
        $client_name, $contact_no, $email_id, $project_name, $project_location,
        $prop_type, $bhk_area, $dob, $anniver_date, $visit_date,
        $referral, $scope, $units_req, $work_type, $budget,
        $purpose, $start_date, $handover, $move_in, $house_warming,
        $follow_up, $qna, $recording_path, $floor_plan_path, $ref_design_path, $status, $id
    );

    if ($stmt->execute()) {
        header("Location: leads.php");
    } else {
        echo "Update failed: " . $stmt->error;
    }
}








$row= [];
$ld_update = false;
if(isset($_GET['ld_id'])){
    $id = $_GET['ld_id'];
    $result = $conn->query("SELECT * FROM kyc_submissions WHERE id=$id");
    $row = $result->fetch_assoc();
    $ld_update = true; 
}