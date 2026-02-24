<?php
include __DIR__ . '/includes/auth.php';

$phone = '+228-96849538';
$contact_email = 'akvaservice.tg@gmail.com';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (is_admin()) {
        flash_set('error', 'Les administrateurs ne peuvent pas envoyer de message via ce formulaire.');
        header('Location: ' . BASE_URL . 'contact.php');
        exit;
    }

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone_input = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') $errors[] = 'Le nom est requis.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Un email valide est requis.';
    if ($message === '') $errors[] = 'Le message est requis.';

    if (empty($errors)) {
        $subject = 'Nouveau message de contact - Ma Bibliothèque';
        $body = "Nom: {$name}\nEmail: {$email}\nTéléphone: {$phone_input}\n\nMessage:\n{$message}\n\nIP: " . ($_SERVER['REMOTE_ADDR'] ?? 'N/A');
        $headers = "From: {$email}\r\nReply-To: {$email}\r\n";

        // Utiliser le wrapper mail (PHPMailer si configuré) ou le fallback natif
        include_once __DIR__ . '/includes/mailer.php';
        $sent = send_mail($contact_email, $subject, $body, $email, $name);

        // Si l'envoi échoue (ex: environ local), sauvegarder dans un fichier
        if (!$sent) {
            $data_dir = __DIR__ . '/data';
            if (!file_exists($data_dir)) mkdir($data_dir, 0755, true);
            $log = $data_dir . '/contacts.log';
            $entry = json_encode([
                'name' => $name,
                'email' => $email,
                'phone' => $phone_input,
                'message' => $message,
                'time' => time(),
                'ip' => $_SERVER['REMOTE_ADDR'] ?? ''
            ]) . PHP_EOL;
            file_put_contents($log, $entry, FILE_APPEND | LOCK_EX);
            $sent = true; // on considère comme réussi car conservé
        }

        if ($sent) {
            flash_set('success', 'Votre message a été envoyé. Merci de nous avoir contactés.');
            header('Location: ' . BASE_URL . 'contact.php');
            exit;
        } else {
            $errors[] = 'Impossible d\'envoyer votre message pour le moment. Veuillez réessayer plus tard.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<h1 class="page-title">Contactez-nous</h1>

<?php if ($msg = flash_get('success')): ?>
    <div class="alert alert-success"><?php echo $msg; ?></div>
<?php endif; ?>
<?php if (!empty($errors)): ?>
    <?php foreach ($errors as $e): ?>
        <div class="alert alert-error"><?php echo esc($e); ?></div>
    <?php endforeach; ?>
<?php endif; ?>

<div class="form" style="display:flex; gap:2rem; flex-wrap:wrap; align-items:flex-start;">
    <div style="flex:1; min-width:260px;">
        <h2>Informations</h2>
        <p>Vous pouvez nous joindre par téléphone ou email :</p>
        <p><strong>Téléphone :</strong> <?php echo esc($phone); ?></p>
        <p><strong>Email :</strong> <a href="mailto:<?php echo esc($contact_email); ?>"><?php echo esc($contact_email); ?></a></p>

        <h3 style="margin-top:1rem;">Adresse</h3>
        <p>Ma Bibliothèque</p>
    </div>

    <?php if (!is_admin()): ?>
    <div style="flex:1; min-width:300px;">
        <h2>Envoyer un message</h2>
        <form method="post">
            <div class="form-group">
                <label for="name">Nom</label>
                <input id="name" name="name" type="text" required value="<?php echo esc($_POST['name'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" required value="<?php echo esc($_POST['email'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="phone">Téléphone (optionnel)</label>
                <input id="phone" name="phone" type="text" value="<?php echo esc($_POST['phone'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="6" style="width:100%; padding:0.5rem; border:1px solid #ddd; border-radius:4px;" required><?php echo esc($_POST['message'] ?? ''); ?></textarea>
            </div>
            <div class="form-actions">
                <button class="btn" type="submit">Envoyer</button>
            </div>
        </form>
    </div>
    <?php else: ?>
    <div style="flex:1; min-width:300px;">
        <h2>Envoyer un message</h2>
        <div class="alert alert-error">Le formulaire de contact n'est pas disponible pour les administrateurs.</div>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
