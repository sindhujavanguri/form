<?php
$adminEmail = 'goriparthinani636@gmail.com';

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'form';

function clean_input($value) {
    return trim((string) $value);
}

function h($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function smtp_read($socket) {
    $data = '';

    while ($line = fgets($socket, 515)) {
        $data .= $line;

        if (isset($line[3]) && $line[3] === ' ') {
            break;
        }
    }

    return $data;
}

function smtp_command($socket, $command, $expectedCode) {
    fwrite($socket, $command . "\r\n");
    $response = smtp_read($socket);

    if (substr($response, 0, 3) !== (string) $expectedCode) {
        throw new Exception('SMTP error: ' . trim($response));
    }
}

function send_smtp_mail($to, $subject, $body, $replyTo, $attachments = []) {
    $config = require __DIR__ . '/mail_config.php';
    $smtpPass = preg_replace('/\s+/', '', $config['smtp_pass'] ?? '');

    if ($smtpPass === '' || $smtpPass === 'PASTE_GMAIL_APP_PASSWORD_HERE') {
        throw new Exception('Gmail app password is not set in mail_config.php.');
    }

    $socket = fsockopen($config['smtp_host'], (int) $config['smtp_port'], $errno, $errstr, 30);

    if (!$socket) {
        throw new Exception('SMTP connection failed: ' . $errstr);
    }

    smtp_read($socket);
    smtp_command($socket, 'EHLO localhost', 250);
    smtp_command($socket, 'STARTTLS', 220);

    if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
        throw new Exception('Could not start SMTP TLS.');
    }

    smtp_command($socket, 'EHLO localhost', 250);
    smtp_command($socket, 'AUTH LOGIN', 334);
    smtp_command($socket, base64_encode($config['smtp_user']), 334);
    smtp_command($socket, base64_encode($smtpPass), 235);
    smtp_command($socket, 'MAIL FROM:<' . $config['from_email'] . '>', 250);
    smtp_command($socket, 'RCPT TO:<' . $to . '>', 250);
    smtp_command($socket, 'DATA', 354);

    $boundary = '=_Appzon_' . bin2hex(random_bytes(12));
    $hasAttachments = count($attachments) > 0;
    $headers = [
        'From: ' . $config['from_name'] . ' <' . $config['from_email'] . '>',
        'Reply-To: ' . $replyTo,
        'To: ' . $to,
        'Subject: ' . $subject,
        'MIME-Version: 1.0',
    ];

    if ($hasAttachments) {
        $headers[] = 'Content-Type: multipart/mixed; boundary="' . $boundary . '"';

        $messageBody = '--' . $boundary . "\r\n";
        $messageBody .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $messageBody .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
        $messageBody .= $body . "\r\n\r\n";

        foreach ($attachments as $attachment) {
            if (empty($attachment['path']) || !is_file($attachment['path'])) {
                continue;
            }

            $fileName = basename($attachment['name'] ?? $attachment['path']);
            $mimeType = $attachment['type'] ?? 'application/octet-stream';
            $fileData = chunk_split(base64_encode(file_get_contents($attachment['path'])));

            $messageBody .= '--' . $boundary . "\r\n";
            $messageBody .= 'Content-Type: ' . $mimeType . '; name="' . addcslashes($fileName, '"\\') . '"' . "\r\n";
            $messageBody .= "Content-Transfer-Encoding: base64\r\n";
            $messageBody .= 'Content-Disposition: attachment; filename="' . addcslashes($fileName, '"\\') . '"' . "\r\n\r\n";
            $messageBody .= $fileData . "\r\n";
        }

        $messageBody .= '--' . $boundary . "--\r\n";
    } else {
        $headers[] = 'Content-Type: text/plain; charset=UTF-8';
        $messageBody = $body;
    }

    $message = implode("\r\n", $headers) . "\r\n\r\n" . $messageBody;
    $message = str_replace("\n.", "\n..", $message);

    fwrite($socket, $message . "\r\n.\r\n");
    $response = smtp_read($socket);

    if (substr($response, 0, 3) !== '250') {
        throw new Exception('SMTP send failed: ' . trim($response));
    }

    smtp_command($socket, 'QUIT', 221);
    fclose($socket);

    return true;
}

$fields = [
    'position' => 'Position Applied For',
    'department' => 'Department',
    'full_name' => 'Full Name',
    'father_name' => "Father's / Guardian's Name",
    'dob' => 'Date of Birth',
    'aadhar' => 'Aadhar Number',
    'gender' => 'Gender',
    'marital_status' => 'Marital Status',
    'phone' => 'Mobile Number',
    'email' => 'Email Address',
    'state' => 'State',
    'district' => 'District',
    'mandal' => 'Mandal',
    'village' => 'Village',
    'address' => 'Current Address',
    'permanent_address' => 'Permanent Address',
    'qualification' => 'Highest Qualification',
    'institution' => 'Institution / University',
    'passing_year' => 'Passing Year',
    'experience' => 'Total Experience',
    'last_company' => 'Previous / Current Company',
    'last_designation' => 'Last Designation',
    'last_salary' => 'Last Drawn Salary',
    'skills' => 'Key Skills',
];

$requiredFields = [
    'position',
    'full_name',
    'phone',
];

$data = [];
$errors = [];

foreach ($fields as $key => $label) {
    $data[$key] = clean_input($_POST[$key] ?? '');

    if (in_array($key, $requiredFields, true) && $data[$key] === '') {
        $errors[] = $label . ' is required.';
    }
}

if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email Address is not valid.';
}

if ($data['aadhar'] !== '' && !preg_match('/^[0-9]{12}$/', $data['aadhar'])) {
    $errors[] = 'Aadhar Number must be 12 digits.';
}

if ($data['phone'] !== '' && !preg_match('/^[0-9]{10}$/', $data['phone'])) {
    $errors[] = 'Mobile Number must be 10 digits.';
}

function save_uploaded_file($fieldName, $allowedTypes, &$errors, $label) {
    if (empty($_FILES[$fieldName]['name'])) {
        return null;
    }

    $fileType = $_FILES[$fieldName]['type'] ?? '';

    if (!in_array($fileType, $allowedTypes, true)) {
        $errors[] = $label . ' file type is not allowed.';
        return null;
    }

    if (($_FILES[$fieldName]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $errors[] = $label . ' upload failed.';
        return null;
    }

    $uploadDir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $extension = strtolower(pathinfo($_FILES[$fieldName]['name'], PATHINFO_EXTENSION));
    $safeName = $fieldName . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
    $targetPath = $uploadDir . DIRECTORY_SEPARATOR . $safeName;

    if (move_uploaded_file($_FILES[$fieldName]['tmp_name'], $targetPath)) {
        return 'uploads/' . $safeName;
    }

    $errors[] = 'Could not save ' . $label . '.';
    return null;
}

function save_uploaded_files($fieldName, $allowedTypes, &$errors, $label) {
    if (empty($_FILES[$fieldName]['name']) || !is_array($_FILES[$fieldName]['name'])) {
        return [];
    }

    $paths = [];
    $fileCount = count($_FILES[$fieldName]['name']);

    for ($index = 0; $index < $fileCount; $index++) {
        if ($_FILES[$fieldName]['name'][$index] === '') {
            continue;
        }

        $fileType = $_FILES[$fieldName]['type'][$index] ?? '';
        $fileError = $_FILES[$fieldName]['error'][$index] ?? UPLOAD_ERR_NO_FILE;

        if (!in_array($fileType, $allowedTypes, true)) {
            $errors[] = $label . ' file type is not allowed for ' . $_FILES[$fieldName]['name'][$index] . '.';
            continue;
        }

        if ($fileError !== UPLOAD_ERR_OK) {
            $errors[] = $label . ' upload failed for ' . $_FILES[$fieldName]['name'][$index] . '.';
            continue;
        }

        $uploadDir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $extension = strtolower(pathinfo($_FILES[$fieldName]['name'][$index], PATHINFO_EXTENSION));
        $safeName = $fieldName . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
        $targetPath = $uploadDir . DIRECTORY_SEPARATOR . $safeName;

        if (move_uploaded_file($_FILES[$fieldName]['tmp_name'][$index], $targetPath)) {
            $paths[] = 'uploads/' . $safeName;
        } else {
            $errors[] = 'Could not save ' . $label . ' file ' . $_FILES[$fieldName]['name'][$index] . '.';
        }
    }

    return $paths;
}

function ensure_application_columns($mysqli) {
    $columns = [
        'department' => 'VARCHAR(150) DEFAULT NULL',
        'expected_salary' => 'VARCHAR(100) DEFAULT NULL',
        'joining_date' => 'DATE DEFAULT NULL',
        'full_name' => 'VARCHAR(150) DEFAULT NULL',
        'marital_status' => 'VARCHAR(50) DEFAULT NULL',
        'nationality' => 'VARCHAR(100) DEFAULT NULL',
        'phone' => 'VARCHAR(20) DEFAULT NULL',
        'email' => 'VARCHAR(150) DEFAULT NULL',
        'current_address' => 'TEXT NULL',
        'institution' => 'VARCHAR(150) DEFAULT NULL',
        'passing_year' => 'VARCHAR(20) DEFAULT NULL',
        'last_company' => 'VARCHAR(150) DEFAULT NULL',
        'last_designation' => 'VARCHAR(150) DEFAULT NULL',
        'last_salary' => 'VARCHAR(100) DEFAULT NULL',
        'skills' => 'TEXT NULL',
        'resume_path' => 'VARCHAR(255) DEFAULT NULL',
        'id_proof_path' => 'VARCHAR(255) DEFAULT NULL',
        'address_proof_path' => 'VARCHAR(255) DEFAULT NULL',
        'certificate_paths' => 'TEXT NULL',
        'reference_id' => 'VARCHAR(40) DEFAULT NULL',
    ];

    foreach ($columns as $column => $definition) {
        $result = $mysqli->query("SHOW COLUMNS FROM applications LIKE '" . $mysqli->real_escape_string($column) . "'");

        if ($result && $result->num_rows === 0) {
            if (!$mysqli->query("ALTER TABLE applications ADD COLUMN `$column` $definition")) {
                throw new Exception('Database schema update failed: ' . $mysqli->error);
            }
        }
    }
}

function generate_reference_id($mysqli) {
    do {
        $referenceId = 'APP-REF-' . str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $stmt = $mysqli->prepare('SELECT id FROM applications WHERE reference_id = ? LIMIT 1');

        if (!$stmt) {
            throw new Exception('Reference ID check failed: ' . $mysqli->error);
        }

        $stmt->bind_param('s', $referenceId);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();
    } while ($exists);

    return $referenceId;
}

$photoPath = save_uploaded_file('photo', ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], $errors, 'Photo');
$resumePath = save_uploaded_file('resume_upload', ['application/pdf', 'image/jpeg', 'image/png', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'], $errors, 'Resume');
$idProofPath = save_uploaded_file('id_proof_upload', ['application/pdf', 'image/jpeg', 'image/png'], $errors, 'ID Proof');
$addressProofPath = save_uploaded_file('address_proof_upload', ['application/pdf', 'image/jpeg', 'image/png'], $errors, 'Address Proof');
$certificatePaths = save_uploaded_files('certificate_upload', ['application/pdf', 'image/jpeg', 'image/png', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'], $errors, 'Certificates');
$referenceId = '';

if (!$errors) {
    $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

    if ($mysqli->connect_error) {
        $errors[] = 'Database connection failed: ' . $mysqli->connect_error;
    } else {
        try {
            ensure_application_columns($mysqli);
        } catch (Exception $exception) {
            $errors[] = $exception->getMessage();
        }

        if (!$errors) {
            $sql = 'INSERT INTO applications (
                state, district, first_name, second_name, age, sex, aadhar_card_number,
                qualification, mail_id, position, mandal, village, photo_path, father_name,
                mobile, dob, experience, certificate_path, other_certificate_path, permanent_address,
                department, expected_salary, joining_date, full_name, marital_status, nationality,
                phone, email, current_address, institution, passing_year, last_company,
                last_designation, last_salary, skills, resume_path, id_proof_path,
                address_proof_path, certificate_paths
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';

            $stmt = $mysqli->prepare($sql);

            if (!$stmt) {
                $errors[] = 'Database prepare failed: ' . $mysqli->error;
            } else {
            $age = 0;
            $lastName = '';
            $dobForDatabase = $data['dob'] !== '' ? $data['dob'] : '1000-01-01';
            $joiningDateForDatabase = null;
            $certificatePath = implode(', ', array_filter($certificatePaths));
            $otherCertificatePath = implode(', ', array_filter([$resumePath, $idProofPath, $addressProofPath]));
            $expectedSalary = '';
            $nationality = '';
            $stmt->bind_param(
                'ssssissssssssssssssssssssssssssssssssss',
                $data['state'],
                $data['district'],
                $data['full_name'],
                $lastName,
                $age,
                $data['gender'],
                $data['aadhar'],
                $data['qualification'],
                $data['email'],
                $data['position'],
                $data['mandal'],
                $data['village'],
                $photoPath,
                $data['father_name'],
                $data['phone'],
                $dobForDatabase,
                $data['experience'],
                $certificatePath,
                $otherCertificatePath,
                $data['permanent_address'],
                $data['department'],
                $expectedSalary,
                $joiningDateForDatabase,
                $data['full_name'],
                $data['marital_status'],
                $nationality,
                $data['phone'],
                $data['email'],
                $data['address'],
                $data['institution'],
                $data['passing_year'],
                $data['last_company'],
                $data['last_designation'],
                $data['last_salary'],
                $data['skills'],
                $resumePath,
                $idProofPath,
                $addressProofPath,
                $certificatePath
            );

            if (!$stmt->execute()) {
                $errors[] = 'Database save failed: ' . $stmt->error;
            } else {
                $applicationId = $mysqli->insert_id;
                $referenceId = generate_reference_id($mysqli);
                $updateReference = $mysqli->prepare('UPDATE applications SET reference_id = ? WHERE id = ?');

                if ($updateReference) {
                    $updateReference->bind_param('si', $referenceId, $applicationId);

                    if (!$updateReference->execute()) {
                        $errors[] = 'Reference ID save failed: ' . $updateReference->error;
                    }

                    $updateReference->close();
                } else {
                    $errors[] = 'Reference ID prepare failed: ' . $mysqli->error;
                }
            }

            $stmt->close();
            }
        }

        $mysqli->close();
    }
}

$mailSent = false;
$mailError = '';

if (!$errors) {
    $subject = 'New Job Application Form';
    $message = "New job application details:\n\n";

    foreach ($fields as $key => $label) {
        $message .= $label . ': ' . $data[$key] . "\n";
    }

    $message .= 'Reference ID: ' . $referenceId . "\n";
    $message .= 'Photo: ' . ($photoPath ?: 'No photo uploaded') . "\n";
    $message .= 'Resume: ' . ($resumePath ?: 'No resume uploaded') . "\n";
    $message .= 'ID Proof: ' . ($idProofPath ?: 'No ID proof uploaded') . "\n";
    $message .= 'Address Proof: ' . ($addressProofPath ?: 'No address proof uploaded') . "\n";
    $message .= 'Certificates: ' . ($certificatePaths ? implode(', ', $certificatePaths) : 'No certificates uploaded') . "\n";
    $attachments = [];

    if ($photoPath) {
        $photoFilePath = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $photoPath);

        if (is_file($photoFilePath)) {
            $attachments[] = [
                'path' => $photoFilePath,
                'name' => 'applicant-photo-' . $referenceId . '.' . pathinfo($photoFilePath, PATHINFO_EXTENSION),
                'type' => mime_content_type($photoFilePath) ?: 'application/octet-stream',
            ];
        }
    }

    try {
        $mailSent = send_smtp_mail($adminEmail, $subject, $message, $data['email'] ?: $adminEmail, $attachments);
    } catch (Exception $exception) {
        $mailError = $exception->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Submit Form</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      min-height: 100vh;
      display: grid;
      place-items: center;
      font-family: Arial, sans-serif;
      background: #f4f6f8;
      color: #1f2937;
      padding: 24px 0;
    }

    main {
      width: min(760px, calc(100% - 32px));
      background: #ffffff;
      border: 1px solid #d8dee6;
      border-radius: 8px;
      padding: 28px;
      box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
    }

    h1 {
      margin: 0 0 16px;
      font-size: 26px;
    }

    p {
      line-height: 1.5;
    }

    ul {
      padding-left: 20px;
    }

    a {
      color: #2563eb;
      font-weight: 700;
    }

    .success {
      border-left: 5px solid #16a34a;
      background: #f0fdf4;
      padding: 14px 16px;
      margin-bottom: 18px;
    }

    .warning {
      border-left: 5px solid #f59e0b;
      background: #fffbeb;
      padding: 14px 16px;
      margin-bottom: 18px;
    }

    .details {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 12px 20px;
      margin: 20px 0;
      padding: 18px;
      border: 1px solid #d8dee6;
      border-radius: 8px;
      background: #f8fafc;
    }

    .detail {
      min-width: 0;
    }

    .detail strong {
      display: block;
      margin-bottom: 4px;
      font-size: 13px;
      color: #475569;
    }

    .detail span {
      overflow-wrap: anywhere;
      color: #0f172a;
      font-size: 15px;
    }

    .file-link {
      grid-column: 1 / -1;
    }

    .reference-card {
      text-align: center;
      border: 1px solid #cfe4df;
      border-radius: 10px;
      padding: 26px 22px;
      margin: 22px 0;
      background: linear-gradient(180deg, #ffffff, #f3fbf9);
      box-shadow: 0 14px 34px rgba(15, 118, 110, 0.1);
    }

    .reference-label {
      margin: 0 0 8px;
      color: #475569;
      font-size: 14px;
      font-weight: 700;
      text-transform: uppercase;
    }

    .reference-id {
      margin: 0;
      color: #0f766e;
      font-size: clamp(26px, 5vw, 38px);
      font-weight: 800;
      letter-spacing: 1px;
      overflow-wrap: anywhere;
    }

    .back-button {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 44px;
      padding: 0 18px;
      border-radius: 6px;
      color: #ffffff;
      background: #21425f;
      text-decoration: none;
      font-weight: 700;
    }

    .back-button:hover {
      background: #162f45;
    }

    @media (max-width: 640px) {
      .details {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <main>
    <?php if ($errors): ?>
      <h1>Form Not Submitted</h1>
      <p>Please fix these details:</p>
      <ul>
        <?php foreach ($errors as $error): ?>
          <li><?php echo h($error); ?></li>
        <?php endforeach; ?>
      </ul>
      <p><a href="index.php">Go back to form</a></p>
    <?php else: ?>
      <h1>Applied Successfully</h1>
      <div class="success">Your application has been submitted successfully.</div>
      <div class="reference-card">
        <p class="reference-label">Reference ID</p>
        <p class="reference-id"><?php echo h($referenceId); ?></p>
      </div>
      <p><a class="back-button" href="index.php">Back to Application Form</a></p>
    <?php endif; ?>
  </main>
</body>
</html>
