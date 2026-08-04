<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class NotificationService
{
    private $mailer;

    public function __construct()
    {
        $this->mailer = new PHPMailer(true);
        $this->configurerSMTP();
    }

    private function configurerSMTP(): void
{
    $config = (new \App\Models\ParametreSmtp())->get();

    $host     = $config['smtp_host'] ?? SMTP_HOST;
    $port     = $config['smtp_port'] ?? SMTP_PORT;
    $user     = $config['smtp_user'] ?? SMTP_USER;
    $pass     = $config['smtp_pass'] ?? SMTP_PASS;
    $fromName = $config['smtp_from_name'] ?? SMTP_FROM_NAME;

    $this->mailer->isSMTP();
    $this->mailer->Host       = $host;
    $this->mailer->SMTPAuth   = true;
    $this->mailer->Username   = $user;
    $this->mailer->Password   = $pass;
    $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $this->mailer->Port       = $port;
    $this->mailer->CharSet    = 'UTF-8';
    $this->mailer->setFrom($user, $fromName);
}

    private function envoyer(string $destinataireEmail, string $destinataireNom, string $sujet, string $corpsHtml): bool
    {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($destinataireEmail, $destinataireNom);
            $this->mailer->isHTML(true);
            $this->mailer->Subject = $sujet;
            $this->mailer->Body    = $corpsHtml;
            $this->mailer->AltBody = strip_tags($corpsHtml);

            return $this->mailer->send();
        } catch (Exception $e) {
            error_log('Erreur envoi email : ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Construit un lien de reconnexion intelligent : si le destinataire est déjà
     * connecté avec le bon compte au moment du clic, il accède directement à la page,
     * sans repasser par le login. Sinon, une connexion est exigée.
     */
    private function lienRelogin(int $demandeId, int $utilisateurId): string
    {
        $next = urlencode('demande/detail/' . $demandeId);
        return BASE_URL . "auth/relogin?next={$next}&uid={$utilisateurId}";
    }

    public function notifierNouvelleEtape(array $demande, array $validateur): bool
    {
        $lienPortail = $this->lienRelogin($demande['id'], $validateur['id']);

        $sujet = "Demande à valider : {$demande['type_nom']}";
        $corps = "
            <p>Bonjour,</p>
            <p>Une demande de type <strong>{$demande['type_nom']}</strong> est en attente de votre validation.</p>
            <p><a href='{$lienPortail}'>Consulter le détail sur le portail</a></p>
        ";

        return $this->envoyer($validateur['email'], $validateur['prenom'], $sujet, $corps);
    }

    public function notifierRejet(array $demande, array $demandeur, string $motif): bool
    {
        $lienPortail = $this->lienRelogin($demande['id'], $demandeur['id']);

        $sujet = "Demande rejetée : {$demande['type_nom']}";
        $corps = "
            <p>Bonjour,</p>
            <p>Votre demande <strong>{$demande['type_nom']}</strong> a été rejetée.</p>
            <p><strong>Motif :</strong> {$motif}</p>
            <p><a href='{$lienPortail}'>Corriger et resoumettre</a></p>
        ";

        return $this->envoyer($demandeur['email'], $demandeur['prenom'], $sujet, $corps);
    }

    public function notifierServiceInformatique(array $demande, array $utilisateurIT): bool
    {
        $lienPortail = $this->lienRelogin($demande['id'], $utilisateurIT['id']);

        $sujet = "Demande validée, prête pour création dans Sage X3 : {$demande['type_nom']}";
        $corps = "
            <p>Bonjour,</p>
            <p>La demande <strong>{$demande['type_nom']}</strong> (n°{$demande['id']}) a été validée par tous les services.</p>
            <p>Merci de la créer dans Sage X3 puis de <a href='{$lienPortail}'>clôturer la demande sur le portail</a>.</p>
        ";

        return $this->envoyer($utilisateurIT['email'], $utilisateurIT['prenom'], $sujet, $corps);
    }

    public function notifierCloture(array $demande, array $demandeur, string $codeSageX3): bool
    {
        $lienPortail = $this->lienRelogin($demande['id'], $demandeur['id']);

        $sujet = "Demande créée dans Sage X3 : {$demande['type_nom']}";
        $corps = "
            <p>Bonjour,</p>
            <p>Votre demande <strong>{$demande['type_nom']}</strong> (n°{$demande['id']}) a été créée avec succès dans Sage X3.</p>
            <p><strong>Code Sage X3 :</strong> {$codeSageX3}</p>
            <p><a href='{$lienPortail}'>Consulter la fiche et le PDF signé</a></p>
        ";

        return $this->envoyer($demandeur['email'], $demandeur['prenom'], $sujet, $corps);
    }
}