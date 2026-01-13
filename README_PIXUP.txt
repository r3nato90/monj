
PIXUP – VALIDAÇÃO IMPLEMENTADA

Campos obrigatórios (docs oficiais):
- bearer_token
- wallet_id
- environment (sandbox|production)

create_pix.php:
- Usa environment corretamente
- Define expiração em 7 minutos (420s)
- Usa endpoint correto conforme ambiente

Webhook pixup.php:
- Escuta event = charge.paid
- Atualiza pagamento por reference
- Loga payload bruto para auditoria

Nenhuma abstração SaaS.
Integração direta conforme documentação.
