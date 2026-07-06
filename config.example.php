<?php
// Copie este arquivo para config.php e preencha com as credenciais reais.
// NUNCA faça commit do config.php — ele está no .gitignore.

return [
    // Email de origem (conta criada na Hostinger)
    'smtp_user'     => 'contato@edumachadomusic.ch',
    'smtp_password' => 'SUA_SENHA_AQUI',

    // Configurações SMTP da Hostinger
    'smtp_host'     => 'smtp.hostinger.com',
    'smtp_port'     => 587,          // 587 = STARTTLS | 465 = SSL
    'smtp_secure'   => 'tls',        // 'tls' ou 'ssl'

    // Para quem as mensagens do formulário devem chegar
    'mail_to'       => 'contato@edumachadomusic.ch',
    'mail_to_name'  => 'Eduardo Machado',

    // Nome exibido no campo "De" do email
    'mail_from_name' => 'Site Eduardo Machado',
];
