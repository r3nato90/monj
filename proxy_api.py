#!/usr/bin/env python3
"""
Proxy simples para resolver problemas de CORS com a API de CPF
"""
from http.server import HTTPServer, SimpleHTTPRequestHandler
import json
import urllib.request
import urllib.parse
from urllib.error import HTTPError
import base64

# ==========================================
# 🔐 CREDENCIAIS DO GATEWAY DE PAGAMENTO
# ==========================================
# HuraPay API Credentials
HURAPAY_PUBLIC_KEY = "pk_97y8d5NBp90dr1uUtmOXr8MII4BDPR_iL63PRQeb5ytxqWXm"
HURAPAY_SECRET_KEY = "sk_PW8gk4T-LnGZU10XUV6b20n9s09cGjE6QvUqonpFSVgJgZIz"

# ⚠️ MODO DE SIMULAÇÃO (para desenvolvimento)
# Define como True para usar PIX simulado quando credenciais reais falharem
HURAPAY_SIMULATION_MODE = False  # ✅ DESATIVADO - Credenciais válidas configuradas!

# IMPORTANTE: Para produção, mova estas credenciais para variáveis de ambiente:
# import os
# HURAPAY_PUBLIC_KEY = os.environ.get('HURAPAY_PUBLIC_KEY', '')
# HURAPAY_SECRET_KEY = os.environ.get('HURAPAY_SECRET_KEY', '')
# ==========================================

def create_hurapay_auth_header():
    """
    Cria header de autenticação HTTP Basic Auth para HuraPay
    Username: PUBLIC_KEY
    Password: SECRET_KEY
    """
    # Formato: "public_key:secret_key"
    credentials = f"{HURAPAY_PUBLIC_KEY}:{HURAPAY_SECRET_KEY}"
    # Codificar em base64
    encoded = base64.b64encode(credentials.encode('utf-8')).decode('utf-8')
    return f"Basic {encoded}"

class CORSRequestHandler(SimpleHTTPRequestHandler):
    
    def end_headers(self):
        # Adicionar headers CORS
        self.send_header('Access-Control-Allow-Origin', '*')
        self.send_header('Access-Control-Allow-Methods', 'GET, POST, OPTIONS')
        self.send_header('Access-Control-Allow-Headers', 'Content-Type')
        SimpleHTTPRequestHandler.end_headers(self)
    
    def do_OPTIONS(self):
        print(f"🔍 [OPTIONS] Recebido: {self.path}")
        self.send_response(200)
        self.send_header('Access-Control-Allow-Origin', '*')
        self.send_header('Access-Control-Allow-Methods', 'GET, POST, OPTIONS')
        self.send_header('Access-Control-Allow-Headers', 'Content-Type')
        self.end_headers()
    
    def do_GET(self):
        # Tratar requisições para API de CPF
        if self.path.startswith('/api/consultar-cpf?'):
            self.handle_cpf_api()
        # Tratar requisições para APIs que não existem
        elif self.path.startswith('/api/farmacias-por-ip'):
            self.handle_mock_farmacias()
        elif self.path.startswith('/api/ip-geo'):
            self.handle_mock_geo()
        elif self.path.startswith('/api/buscar-servicos-saude/'):
            self.handle_buscar_servicos_saude()
        # 🔥 NOVO: Endpoint para verificar status de pagamento
        elif self.path.startswith('/check-payment-status/'):
            self.handle_check_payment_status()
        else:
            # Servir arquivos estáticos
            super().do_GET()
    
    def do_POST(self):
        print(f"\n{'='*60}")
        print(f"📥 [POST] Recebido: {self.path}")
        print(f"📋 [POST] Headers: {dict(self.headers)}")
        print(f"🌐 [POST] Client: {self.client_address}")
        print(f"🔍 [DEBUG] Path repr: {repr(self.path)}")
        print(f"🔍 [DEBUG] Path type: {type(self.path)}")
        print(f"🔍 [DEBUG] Comparando com '/processar_pagamento_mounjaro': {self.path == '/processar_pagamento_mounjaro'}")
        print(f"{'='*60}\n")

        # Tratar POST para API de CPF
        if self.path == '/api/consultar-cpf':
            content_length = int(self.headers['Content-Length'])
            post_data = self.rfile.read(content_length)
            data = json.loads(post_data.decode('utf-8'))
            cpf = data.get('cpf', '')
            self.handle_cpf_api_with_cpf(cpf)
        # 🔥 CORREÇÃO: Adicionar endpoint para calcular preço
        elif self.path == '/api/calcular-preco':
            self.handle_calcular_preco()
        # 🔥 NOVO: Endpoint para processar pagamento Mounjaro
        elif self.path == '/processar_pagamento_mounjaro':
            print(f"✅ [POST] ENTROU NO HANDLER DE PAGAMENTO!")
            self.handle_processar_pagamento()
        # 🎯 NOVO: Proxy para UTMify tracking (resolver CORS)
        elif self.path.startswith('/utmify-tracking'):
            print(f"✅ [POST] Entrando no handler UTMify")
            self.handle_utmify_tracking()
        else:
            print(f"❌ [POST] Path não reconhecido: {self.path}")
            self.send_error(404)
    
    def handle_cpf_api(self):
        """Proxy para API de CPF - NOVA API World Ecletix"""
        try:
            # Extrair CPF da query string
            query = urllib.parse.urlparse(self.path).query
            params = urllib.parse.parse_qs(query)
            cpf = params.get('cpf', [''])[0]

            if not cpf:
                self.send_error(400, "CPF não fornecido")
                return

            # 🆕 NOVA API - World Ecletix (muito mais completa!)
            api_url = f"https://world-ecletix.onrender.com/api/consultarcpf?cpf={cpf}"

            print(f"🔍 Consultando NOVA API World Ecletix: {api_url}")

            # Adicionar timeout e headers
            req = urllib.request.Request(api_url)
            req.add_header('User-Agent', 'Mozilla/5.0')

            # Tentar até 2 vezes com timeout de 60 segundos
            max_retries = 2
            for attempt in range(max_retries):
                try:
                    print(f"🔄 Tentativa {attempt + 1}/{max_retries}...")
                    with urllib.request.urlopen(req, timeout=60) as response:
                        data = response.read()
                        print(f"✅ Resposta recebida: {len(data)} bytes")
                        break
                except Exception as e:
                    if attempt < max_retries - 1:
                        print(f"⚠️  Tentativa {attempt + 1} falhou: {e}. Tentando novamente...")
                        continue
                    else:
                        raise

            # Decodificar resposta
            api_response = json.loads(data.decode('utf-8'))

            # Verificar se encontrou dados
            resultado = api_response.get('resultado', '')
            if not resultado or 'NÃO ENCONTRADO' in str(resultado).upper() or 'CPF INVALIDO' in str(resultado).upper():
                print(f"❌ CPF não encontrado na base de dados")
                error_response = {
                    "error": "CPF não encontrado",
                    "message": "CPF não localizado na base de dados governamental"
                }
                self.send_response(404)
                self.send_header('Content-Type', 'application/json')
                self.send_header('Access-Control-Allow-Origin', '*')
                self.send_header('Access-Control-Allow-Methods', 'GET, POST, OPTIONS')
                self.send_header('Access-Control-Allow-Headers', 'Content-Type')
                self.end_headers()
                self.wfile.write(json.dumps(error_response).encode())
                return

            # Fazer parsing dos dados para formato compatível
            parsed_data = self.parse_world_ecletix_cpf(api_response['resultado'])
            print(f"✅ Dados parseados com sucesso")
            print(f"   📧 E-mails encontrados: {len(parsed_data.get('emails', []))}")
            print(f"   📱 Telefones encontrados: {len(parsed_data.get('telefones', []))}")

            self.send_response(200)
            self.send_header('Content-Type', 'application/json')
            self.send_header('Access-Control-Allow-Origin', '*')
            self.send_header('Access-Control-Allow-Methods', 'GET, POST, OPTIONS')
            self.send_header('Access-Control-Allow-Headers', 'Content-Type')
            self.end_headers()
            self.wfile.write(json.dumps(parsed_data).encode())

        except HTTPError as e:
            print(f"❌ HTTPError: {e.code} - {e.reason}")
            self.send_error(e.code, str(e))
        except Exception as e:
            print(f"❌ Erro ao consultar API: {type(e).__name__} - {e}")
            import traceback
            traceback.print_exc()
            self.send_error(500, "Erro ao consultar API")

    def parse_world_ecletix_cpf(self, resultado_texto):
        """
        Parse da resposta em texto da API World Ecletix
        Converte para formato compatível com o código existente
        """
        import re

        def extract_field(pattern, default=''):
            """Extrai um campo usando regex"""
            match = re.search(pattern, resultado_texto)
            if match:
                value = match.group(1).strip()
                # Remover valores inválidos
                invalid_values = ['SEM INFORMAÇÃO', 'SEM INFORMACAO', 'NÃO INFORMADO',
                                'NAO INFORMADO', 'INDEFINIDO', 'NÃO CONSTA', 'NAO CONSTA']
                if value.upper() in invalid_values:
                    return default
                return value
            return default

        # Extrair dados básicos
        nome = extract_field(r'•\s*Nome:\s*(.+?)(?:\n|$)')
        nascimento = extract_field(r'•\s*Data de Nascimento:\s*(\d{2}/\d{2}/\d{4})')
        mae = extract_field(r'•\s*Nome da Mãe:\s*(.+?)(?:\n|$)')
        pai = extract_field(r'•\s*Nome do Pai:\s*(.+?)(?:\n|$)')
        escolaridade = extract_field(r'•\s*Escolaridade:\s*(.+?)(?:\n|$)')
        situacao = extract_field(r'•\s*Situação Cadastral:\s*(.+?)(?:\n|$)', 'REGULAR')
        sexo = extract_field(r'•\s*Sexo:\s*([FM])', 'M')

        # Extrair localização (primeiro município listado em ENDEREÇOS)
        localizacao = ''
        endereco_match = re.search(r'📍\s*ENDEREÇOS.*?🏠\s*ENDEREÇO\s*\d+\s*\n(.*?)(?:🏠|📞|📧|👥)', resultado_texto, re.DOTALL)
        if endereco_match:
            primeiro_endereco = endereco_match.group(1).strip()
            # Extrair cidade/UF do endereço (formato: • Cidade/UF: CIDADE/UF)
            cidade_match = re.search(r'•\s*Cidade/UF:\s*([A-Z\s]+)/([A-Z]{2})', primeiro_endereco)
            if cidade_match:
                cidade = cidade_match.group(1).strip()
                uf = cidade_match.group(2).strip()
                localizacao = f"{cidade}, {uf}"

        # Extrair e-mails
        emails = []
        # Buscar seção de E-MAILS e extrair emails individuais
        emails_section = re.search(r'📧\s*E-MAILS\s*\n(.*?)(?:\n\n👥|\n\n🗳️|\n\n💰|\Z)', resultado_texto, re.DOTALL)
        if emails_section:
            # Buscar por padrão • E-mail: email@exemplo.com
            email_matches = re.findall(r'•\s*E-mail:\s*([^\s\n]+@[^\s\n]+)', emails_section.group(1))
            for email in email_matches:
                email = email.strip()
                if email and '@' in email and '.' in email:
                    # Extrair provedor
                    provedor = email.split('@')[1] if '@' in email else 'desconhecido'
                    emails.append({
                        'email': email.lower(),
                        'provedor': provedor
                    })

        # Extrair telefones
        telefones = []
        # Buscar seção de TELEFONES
        telefones_section = re.search(r'📞\s*TELEFONES\s*\n(.*?)(?:\n\n📧|\n\n👥|\Z)', resultado_texto, re.DOTALL)
        if telefones_section:
            # Buscar por padrão: • Número: 11999999999
            telefone_blocks = re.findall(r'📱\s*TELEFONE\s*\d+\s*\n(.*?)(?:📱|📧|\n\n)', telefones_section.group(1), re.DOTALL)
            for block in telefone_blocks:
                # Extrair número e operadora
                numero_match = re.search(r'•\s*Número:\s*(\d+)', block)
                operadora_match = re.search(r'•\s*Operadora:\s*(.+?)(?:\n|$)', block)
                status_match = re.search(r'•\s*Status:\s*(.+?)(?:\n|$)', block)

                if numero_match and operadora_match:
                    numero = numero_match.group(1).strip()
                    operadora = operadora_match.group(1).strip()
                    status = status_match.group(1).strip() if status_match else 'ATIVO'

                    # Filtrar telefones inválidos e apenas ativos
                    if operadora.upper() not in ['NÃO INFORMADO', 'NAO INFORMADO', 'INDEFINIDO', 'SEM INFORMAÇÃO']:
                        if status.upper() in ['ATIVO', 'ATIVA']:
                            # Aceitar celulares (11 dígitos) e fixos (10 dígitos)
                            if len(numero) == 11 and numero[2] == '9':
                                # Celular: (XX) XXXXX-XXXX
                                numero_formatado = f"({numero[:2]}) {numero[2:7]}-{numero[7:]}"
                                telefones.append({
                                    'telefone': numero_formatado,
                                    'operadora': operadora.upper()
                                })
                            elif len(numero) == 10:
                                # Fixo: (XX) XXXX-XXXX
                                numero_formatado = f"({numero[:2]}) {numero[2:6]}-{numero[6:]}"
                                telefones.append({
                                    'telefone': numero_formatado,
                                    'operadora': operadora.upper()
                                })

        # Retornar no formato compatível com o código existente
        return {
            'nome': nome,
            'cpf': extract_field(r'•\s*CPF:\s*(\d+)'),
            'nascimento': nascimento,
            'situacao': situacao,
            'mae': mae,
            'pai': pai,
            'sexo': sexo,
            'localizacao': localizacao,
            'escolaridade': escolaridade,
            # Novos campos para autocompletar
            'emails': emails,  # Lista de e-mails
            'telefones': telefones  # Lista de telefones com operadora
        }
    
    def handle_cpf_api_with_cpf(self, cpf):
        """Proxy para API de CPF (via POST) - NOVA API World Ecletix"""
        try:
            # 🆕 NOVA API - World Ecletix
            api_url = f"https://world-ecletix.onrender.com/api/consultarcpf?cpf={cpf}"

            print(f"🔍 [POST] Consultando NOVA API World Ecletix: {cpf}")

            req = urllib.request.Request(api_url)
            req.add_header('User-Agent', 'Mozilla/5.0')

            # Tentar até 2 vezes com timeout de 60 segundos
            max_retries = 2
            for attempt in range(max_retries):
                try:
                    print(f"🔄 Tentativa {attempt + 1}/{max_retries}...")
                    with urllib.request.urlopen(req, timeout=60) as response:
                        data = response.read()
                        break
                except Exception as e:
                    if attempt < max_retries - 1:
                        print(f"⚠️  Tentativa {attempt + 1} falhou: {e}. Tentando novamente...")
                        continue
                    else:
                        raise

            # Decodificar e parsear
            api_response = json.loads(data.decode('utf-8'))

            # Verificar se encontrou
            resultado = api_response.get('resultado', '')
            if not resultado or 'NÃO ENCONTRADO' in str(resultado).upper() or 'CPF INVALIDO' in str(resultado).upper():
                error_response = {
                    "error": "CPF não encontrado"
                }
                self.send_response(404)
                self.send_header('Content-Type', 'application/json')
                self.end_headers()
                self.wfile.write(json.dumps(error_response).encode())
                return

            # Parsear dados
            parsed_data = self.parse_world_ecletix_cpf(api_response['resultado'])

            self.send_response(200)
            self.send_header('Content-Type', 'application/json')
            self.end_headers()
            self.wfile.write(json.dumps(parsed_data).encode())

        except HTTPError as e:
            self.send_error(e.code, str(e))
        except Exception as e:
            print(f"Erro ao consultar API: {e}")
            self.send_error(500, "Erro ao consultar API")
    
    def handle_mock_farmacias(self):
        """Mock para API de farmácias (não implementada)"""
        # Estrutura corrigida para corresponder ao que o código espera
        mock_data = {
            "success": True,
            "data": {
                "pharmacies": [],
                "location": {
                    "city": "São Paulo",
                    "region": "SP"
                }
            }
        }
        
        self.send_response(200)
        self.send_header('Content-Type', 'application/json')
        self.end_headers()
        self.wfile.write(json.dumps(mock_data).encode())
    
    def handle_mock_geo(self):
        """API de geolocalização baseada no IP do cliente"""
        try:
            # Obter IP do cliente
            client_ip = self.client_address[0]

            print(f"🌍 Buscando geolocalização para IP: {client_ip}")

            # Se for localhost, usar IP público de exemplo para teste
            if client_ip in ['127.0.0.1', '::1', 'localhost']:
                print("⚠️  IP localhost detectado - usando API sem IP específico")
                geo_url = 'http://ip-api.com/json/?fields=status,country,countryCode,region,regionName,city,zip,lat,lon,timezone'
            else:
                geo_url = f'http://ip-api.com/json/{client_ip}?fields=status,country,countryCode,region,regionName,city,zip,lat,lon,timezone'

            # Fazer requisição para API de geolocalização
            with urllib.request.urlopen(geo_url, timeout=5) as response:
                geo_data = json.loads(response.read().decode())

                if geo_data.get('status') == 'success':
                    print(f"✅ Localização obtida: {geo_data.get('city')}, {geo_data.get('regionName')}")

                    self.send_response(200)
                    self.send_header('Content-Type', 'application/json')
                    self.send_header('Access-Control-Allow-Origin', '*')
                    self.end_headers()
                    self.wfile.write(json.dumps(geo_data).encode())
                else:
                    raise Exception("Geolocation API returned error")

        except Exception as e:
            print(f"❌ Erro ao buscar geolocalização: {e}")

            # Fallback para dados mockados
            mock_data = {
                "city": "São Paulo",
                "region": "SP",
                "regionName": "São Paulo",
                "country": "BR",
                "countryCode": "BR",
                "lat": -23.5505,
                "lon": -46.6333
            }

            self.send_response(200)
            self.send_header('Content-Type', 'application/json')
            self.send_header('Access-Control-Allow-Origin', '*')
            self.end_headers()
            self.wfile.write(json.dumps(mock_data).encode())
    
    def handle_buscar_servicos_saude(self):
        """Mock para API de busca de serviços de saúde por CEP"""
        # Extrair CEP da URL
        cep = self.path.split('/')[-1]
        
        print(f"🏥 Buscando serviços de saúde para CEP: {cep}")
        
        # Mock de estabelecimentos de saúde
        mock_data = {
            "success": True,
            "cep": cep,
            "data": {
                "estabelecimentos": [
                    {
                        "name": "UBS Centro - Barra Funda",
                        "nome": "UBS Centro - Barra Funda",
                        "tipo": "Unidade Básica de Saúde",
                        "endereco": "Rua das Flores, 123",
                        "vicinity": "Rua das Flores, 123 - Centro",
                        "bairro": "Centro",
                        "cidade": "São Paulo",
                        "estado": "SP",
                        "telefone": "(11) 3333-4444",
                        "horario": "Segunda a Sexta: 7h às 17h",
                        "distancia": "1.2 km"
                    },
                    {
                        "name": "UBS Vila Mariana",
                        "nome": "UBS Vila Mariana",
                        "tipo": "Unidade Básica de Saúde",
                        "endereco": "Av. Paulista, 1000",
                        "vicinity": "Av. Paulista, 1000 - Vila Mariana",
                        "bairro": "Vila Mariana",
                        "cidade": "São Paulo",
                        "estado": "SP",
                        "telefone": "(11) 3344-5566",
                        "horario": "Segunda a Sexta: 8h às 18h",
                        "distancia": "2.5 km"
                    },
                    {
                        "name": "Hospital Municipal Dr. Fernando Mauro",
                        "nome": "Hospital Municipal Dr. Fernando Mauro",
                        "tipo": "Hospital",
                        "endereco": "Rua da Saúde, 500",
                        "vicinity": "Rua da Saúde, 500 - Centro",
                        "bairro": "Centro",
                        "cidade": "São Paulo",
                        "estado": "SP",
                        "telefone": "(11) 3555-6677",
                        "horario": "24 horas",
                        "distancia": "3.0 km"
                    }
                ]
            }
        }
        
        self.send_response(200)
        self.send_header('Content-Type', 'application/json')
        self.end_headers()
        self.wfile.write(json.dumps(mock_data).encode())
    
    def handle_calcular_preco(self):
        """Endpoint para calcular preço baseado no questionário de saúde"""
        try:
            # Tabela de preços por dosagem
            TABELA_PRECOS = {
                '2.5mg': 89.90,
                '5mg': 139.80,
                '7.5mg': 189.90,
                '10mg': 239.90,
                '12.5mg': 289.90,
                '15mg': 339.90
            }

            # Ler dados do questionário
            content_length = int(self.headers['Content-Length'])
            post_data = self.rfile.read(content_length)
            questionario_data = json.loads(post_data.decode('utf-8'))

            print(f"📊 Calculando preço para dados: {questionario_data}")

            # Lógica de cálculo de preço baseada nas respostas
            dosagem_recomendada = "2.5mg"
            razao_recomendacao = "Dose inicial padrão recomendada"
            proxima_avaliacao = "4 semanas"

            # Ajustar dosagem baseado nas respostas do questionário
            peso = questionario_data.get('peso', '')

            if peso == 'mais100':
                dosagem_recomendada = "7.5mg"
                razao_recomendacao = "Dose ajustada para peso acima de 100kg"
                proxima_avaliacao = "6 semanas"
            elif peso == 'menos60':
                dosagem_recomendada = "2.5mg"
                razao_recomendacao = "Dose inicial reduzida para peso abaixo de 60kg"
                proxima_avaliacao = "3 semanas"

            # Obter preço baseado na dosagem recomendada
            preco_base = TABELA_PRECOS.get(dosagem_recomendada, 89.90)

            # Retornar resposta
            response_data = {
                "success": True,
                "data": {
                    "preco_base": preco_base,
                    "dosagemRecomendada": dosagem_recomendada,
                    "razaoRecomendacao": razao_recomendacao,
                    "proximaAvaliacao": proxima_avaliacao
                }
            }

            self.send_response(200)
            self.send_header('Content-Type', 'application/json')
            self.end_headers()
            self.wfile.write(json.dumps(response_data).encode())

            print(f"✅ Preço calculado: R$ {preco_base} - Dosagem: {dosagem_recomendada}")

        except Exception as e:
            print(f"❌ Erro ao calcular preço: {e}")
            error_response = {
                "success": False,
                "error": str(e),
                "data": {
                    "preco_base": 89.90,
                    "dosagemRecomendada": "2.5mg",
                    "razaoRecomendacao": "Dose padrão devido a erro no processamento",
                    "proximaAvaliacao": "4 semanas"
                }
            }
            self.send_response(200)
            self.send_header('Content-Type', 'application/json')
            self.end_headers()
            self.wfile.write(json.dumps(error_response).encode())

    def handle_check_payment_status(self):
        """Verificação de status de pagamento PIX via HuraPay"""
        try:
            # Extrair transaction_id da URL
            transaction_id = self.path.split('/')[-1]
            print(f"🔍 [HURAPAY] Verificando status do pagamento: {transaction_id}")

            # Se for transação simulada, retornar status pending sempre
            if transaction_id.startswith('MOCK_'):
                print(f"🧪 [MOCK] Verificando status de transação simulada")
                mock_status = {
                    "success": True,
                    "transaction_id": transaction_id,
                    "status": "pending",
                    "amount": 0,
                    "pix_code": "",
                    "timestamp": "",
                    "paid": False,
                    "message": "Aguardando pagamento (modo simulação)",
                    "simulation_mode": True
                }
                self.send_response(200)
                self.send_header('Content-Type', 'application/json')
                self.end_headers()
                self.wfile.write(json.dumps(mock_status).encode())
                return

            # Fazer requisição para API HuraPay
            api_url = f"https://api.hurapay.com.br/v1/transactions/{transaction_id}"

            # Preparar requisição com autenticação HTTP Basic Auth
            auth_header = create_hurapay_auth_header()

            req = urllib.request.Request(
                api_url,
                headers={
                    'Accept': 'application/json',
                    'Authorization': auth_header
                },
                method='GET'
            )

            print(f"🔑 [AUTH] Usando HTTP Basic Auth (public:secret)")

            # Enviar requisição
            with urllib.request.urlopen(req, timeout=30) as response:
                response_data = response.read()
                hurapay_response = json.loads(response_data.decode('utf-8'))

                print(f"✅ [HURAPAY] Resposta recebida: {len(response_data)} bytes")

            # Mapear status da HuraPay para nosso formato
            # HuraPay usa: waiting_payment, paid, expired, canceled, refunded
            hurapay_status = hurapay_response.get('status', 'waiting_payment').lower()

            # Mapear para formato padrão
            status_map = {
                'waiting_payment': 'pending',
                'pending': 'pending',
                'paid': 'completed',
                'expired': 'failed',
                'canceled': 'failed',
                'refunded': 'refunded',
                'completed': 'completed'
            }

            mapped_status = status_map.get(hurapay_status, 'pending')

            # Extrair dados do pagamento
            amount = hurapay_response.get('amount', 0) / 100  # Converter centavos para reais

            # Campo correto é 'qrcode' (minúsculo) dentro de 'pix'
            pix_data = hurapay_response.get('pix', {})
            pix_code = pix_data.get('qrcode', '')  # ✅ Campo correto

            print(f"📋 [STATUS] Status HuraPay: {hurapay_status} → Mapeado: {mapped_status}")
            print(f"📋 [STATUS] Amount: R$ {amount}")
            print(f"📋 [STATUS] PIX code: {pix_code[:50] if pix_code else 'N/A'}...")

            # Formatar resposta padronizada
            response_data = {
                "success": True,
                "transaction_id": transaction_id,
                "status": mapped_status,
                "amount": amount,
                "pix_code": pix_code,
                "timestamp": hurapay_response.get('updatedAt', hurapay_response.get('createdAt', '')),
                "paid": mapped_status == 'completed',
                "message": "Pagamento concluído" if mapped_status == 'completed' else "Aguardando pagamento",
                "hurapay_raw": hurapay_response  # Incluir resposta completa para debug
            }

            self.send_response(200)
            self.send_header('Content-Type', 'application/json')
            self.end_headers()
            self.wfile.write(json.dumps(response_data).encode())

            print(f"✅ [HURAPAY] Status: {mapped_status} (HuraPay: {hurapay_status})")

        except HTTPError as e:
            print(f"❌ [HURAPAY] HTTPError: {e.code} - {e.reason}")

            # Se for 404, a transação não existe
            if e.code == 404:
                error_response = {
                    "success": False,
                    "error": "Transação não encontrada",
                    "message": "ID de transação inválido ou expirado"
                }
                self.send_response(404)
            else:
                error_response = {
                    "success": False,
                    "error": str(e),
                    "message": "Erro ao verificar status do pagamento"
                }
                self.send_response(e.code)

            self.send_header('Content-Type', 'application/json')
            self.end_headers()
            self.wfile.write(json.dumps(error_response).encode())

        except Exception as e:
            print(f"❌ [HURAPAY] Erro inesperado: {type(e).__name__} - {e}")
            import traceback
            traceback.print_exc()

            error_response = {
                "success": False,
                "error": str(e),
                "message": "Erro ao verificar status do pagamento"
            }
            self.send_response(500)
            self.send_header('Content-Type', 'application/json')
            self.end_headers()
            self.wfile.write(json.dumps(error_response).encode())

    def generate_mock_pix(self, payment_data):
        """Gera um PIX simulado para desenvolvimento"""
        import hashlib
        import base64
        from datetime import datetime, timedelta
        
        # Gerar transaction_id único baseado nos dados
        transaction_str = f"{payment_data.get('cpf', '')}{payment_data.get('amount', 0)}{datetime.now().isoformat()}"
        transaction_id = f"MOCK_{hashlib.md5(transaction_str.encode()).hexdigest()[:16]}"
        
        # Gerar código PIX válido (formato EMV)
        amount_str = f"{float(payment_data.get('amount', 89.90)):.2f}"
        pix_code = f"00020126580014br.gov.bcb.pix0136mock-gateway-dev-{transaction_id}520400005303986540{len(amount_str)}{amount_str}5802BR5925Programa Monjaro Mock6009SAO PAULO62070503***6304XXXX"
        
        # Gerar QR Code usando API externa (quickchart.io)
        # Isso gera um QR Code visual real que pode ser escaneado
        import urllib.parse
        qr_data = urllib.parse.quote(pix_code)
        pix_qrcode = f"https://quickchart.io/qr?text={qr_data}&size=300&margin=2"
        
        # Calcular expiração (24 horas)
        expires_at = (datetime.now() + timedelta(days=1)).isoformat()
        
        print(f"🧪 [MOCK] PIX simulado gerado: {transaction_id}")
        print(f"🧪 [MOCK] Código PIX: {pix_code[:50]}...")
        print(f"⚠️ [MOCK] ATENÇÃO: Este é um PIX de teste! Configure credenciais reais para produção.")
        
        return {
            "success": True,
            "transaction_id": transaction_id,
            "pix_code": pix_code,
            "pix_qrcode": pix_qrcode,
            "amount": float(payment_data.get('amount', 89.90)),
            "status": "pending",
            "expires_at": expires_at,
            "message": "⚠️ PIX SIMULADO (modo desenvolvimento) - Configure credenciais reais para produção",
            "simulation_mode": True
        }

    def handle_utmify_tracking(self):
        """Proxy para requisições de tracking da UTMify (resolver CORS)"""
        try:
            # Ler dados da requisição
            content_length = int(self.headers.get('Content-Length', 0))
            if content_length > 0:
                post_data = self.rfile.read(content_length)
            else:
                post_data = b'{}'

            # URL da API UTMify
            # Tentar com o Pixel ID na URL (pode ser o formato correto)
            try:
                body_json = json.loads(post_data.decode('utf-8'))
                pixel_id = body_json.get('pixelId', '')
                if pixel_id:
                    api_url = f"https://api.utmify.com.br/tracking/v1/events/{pixel_id}"
                else:
                    api_url = "https://api.utmify.com.br/tracking/v1/events"
            except:
                api_url = "https://api.utmify.com.br/tracking/v1/events"

            print(f"🎯 [UTMIFY] Proxying tracking request to: {api_url}")
            print(f"📋 [UTMIFY] Headers recebidos: {dict(self.headers)}")
            print(f"📦 [UTMIFY] Body recebido: {post_data[:500].decode('utf-8', errors='ignore') if post_data else 'vazio'}")

            # Copiar headers importantes do cliente
            forward_headers = {
                'Content-Type': self.headers.get('Content-Type', 'application/json'),
                'Accept': self.headers.get('Accept', 'application/json'),
                'User-Agent': self.headers.get('User-Agent', 'Mozilla/5.0'),
                'Origin': self.headers.get('Origin', 'http://localhost:8000'),
                'Referer': self.headers.get('Referer', 'http://localhost:8000/')
            }

            # Copiar headers de autorização se existirem
            if 'Authorization' in self.headers:
                forward_headers['Authorization'] = self.headers['Authorization']
            if 'X-Api-Key' in self.headers:
                forward_headers['X-Api-Key'] = self.headers['X-Api-Key']

            print(f"📤 [UTMIFY] Enviando headers: {forward_headers}")

            # Preparar requisição para UTMify
            req = urllib.request.Request(
                api_url,
                data=post_data,
                headers=forward_headers,
                method='POST'
            )

            # Enviar requisição
            try:
                with urllib.request.urlopen(req, timeout=10) as response:
                    response_data = response.read()

                    # Retornar resposta da UTMify
                    self.send_response(200, 'OK')
                    self.send_header('Content-Type', 'application/json; charset=utf-8')
                    self.send_header('Content-Length', str(len(response_data)))
                    self.send_header('Access-Control-Allow-Origin', '*')
                    self.send_header('Access-Control-Allow-Methods', 'POST, OPTIONS')
                    self.send_header('Access-Control-Allow-Headers', 'Content-Type')
                    SimpleHTTPRequestHandler.end_headers(self)
                    self.wfile.write(response_data)

                    print(f"✅ [UTMIFY] Tracking request successful")

            except HTTPError as e:
                # API UTMify retornou erro
                print(f"⚠️ [UTMIFY] API returned error: {e.code}")
                error_body = e.read() if hasattr(e, 'read') else b'{}'
                print(f"⚠️ [UTMIFY] Error response: {error_body.decode('utf-8', errors='ignore')}")

                # Se for 403 (Missing Authentication Token), retornar resposta válida para não quebrar o site
                if e.code == 403:
                    print(f"🔄 [UTMIFY] Retornando resposta fake para evitar quebra do site")
                    print(f"⚠️ [UTMIFY] ATENÇÃO: Pixel ID inválido/desativado! Verifique no painel da UTMify.")

                    # Resposta fake que o pixel.js espera
                    fake_response = {
                        "_id": "fake_response",
                        "success": True,
                        "message": "Tracking simulado - Pixel ID requer configuração",
                        "pixelId": pixel_id if 'pixel_id' in locals() else "unknown",
                        "warning": "Configure o Pixel no painel UTMify: https://app.utmify.com.br"
                    }

                    # Enviar resposta fake
                    response_body = json.dumps(fake_response).encode('utf-8')

                    self.send_response(200, 'OK')
                    self.send_header('Content-Type', 'application/json; charset=utf-8')
                    self.send_header('Content-Length', str(len(response_body)))
                    self.send_header('Access-Control-Allow-Origin', '*')
                    self.send_header('Access-Control-Allow-Methods', 'POST, OPTIONS')
                    self.send_header('Access-Control-Allow-Headers', 'Content-Type')
                    # Não chamar end_headers() aqui - será chamado automaticamente
                    SimpleHTTPRequestHandler.end_headers(self)
                    self.wfile.write(response_body)
                    return

                # Para outros erros, retornar erro real
                self.send_response(e.code)
                self.send_header('Content-Type', 'application/json')
                self.send_header('Access-Control-Allow-Origin', '*')
                self.end_headers()
                self.wfile.write(error_body)

        except Exception as e:
            print(f"❌ [UTMIFY] Error proxying request: {type(e).__name__} - {e}")
            import traceback
            traceback.print_exc()

            error_response = {
                "success": False,
                "error": str(e)
            }
            self.send_response(500)
            self.send_header('Content-Type', 'application/json')
            self.send_header('Access-Control-Allow-Origin', '*')
            self.end_headers()
            self.wfile.write(json.dumps(error_response).encode())

    def handle_processar_pagamento(self):
        """Endpoint para processar pagamento Monjaro e gerar PIX via HuraPay"""
        try:
            # Ler dados do pagamento
            content_length = int(self.headers['Content-Length'])
            post_data = self.rfile.read(content_length)
            payment_data = json.loads(post_data.decode('utf-8'))

            print(f"\n{'='*80}")
            print(f"💳 [PAGAMENTO] INÍCIO DO PROCESSAMENTO")
            print(f"{'='*80}")
            print(f"📋 [DADOS] Cliente: {payment_data.get('name', 'N/A')}")
            print(f"📋 [DADOS] Email: {payment_data.get('email', 'N/A')}")
            print(f"📋 [DADOS] CPF: {payment_data.get('cpf', 'N/A')}")
            print(f"📋 [DADOS] Telefone: {payment_data.get('phone', 'N/A')}")
            print(f"💰 [DADOS] Valor: R$ {payment_data.get('amount', 0)}")
            print(f"💊 [DADOS] Dosagem: {payment_data.get('dosage', 'N/A')}")
            print(f"{'='*80}\n")

            # Extrair dados do cliente
            customer_name = payment_data.get('name', '')
            customer_email = payment_data.get('email', 'contato@monjaro.com.br')
            customer_phone = payment_data.get('phone', '11999999999').replace('(', '').replace(')', '').replace('-', '').replace(' ', '')
            customer_cpf = payment_data.get('cpf', '').replace('.', '').replace('-', '')

            # Calcular valor em centavos
            amount_reais = float(payment_data.get('amount', 89.90))
            amount_cents = int(amount_reais * 100)

            # Obter dosagem
            dosage = payment_data.get('dosage', '2.5mg')

            print(f"🔄 [PROCESSAMENTO] Dados normalizados:")
            print(f"   📱 Telefone limpo: {customer_phone}")
            print(f"   🆔 CPF limpo: {customer_cpf}")
            print(f"   💵 Valor em centavos: {amount_cents}")
            print(f"   💊 Dosagem selecionada: {dosage}\n")

            # Preparar payload para HuraPay
            hurapay_payload = {
                "amount": amount_cents,
                "paymentMethod": "pix",
                "customer": {
                    "name": customer_name,
                    "email": customer_email,
                    "phone": customer_phone,
                    "document": {
                        "number": customer_cpf,
                        "type": "cpf"
                    }
                },
                "items": [
                    {
                        "title": f"Monjaro {dosage}",
                        "unitPrice": amount_cents,
                        "quantity": 1,
                        "tangible": True
                    }
                ]
            }

            print(f"📤 [HURAPAY] Enviando requisição para API...")
            print(f"📦 [HURAPAY] Payload: {json.dumps(hurapay_payload, indent=2)}")

            # Fazer requisição para API HuraPay
            api_url = "https://api.hurapay.com.br/v1/transactions"

            # Preparar requisição com autenticação HTTP Basic Auth
            auth_header = create_hurapay_auth_header()

            req = urllib.request.Request(
                api_url,
                data=json.dumps(hurapay_payload).encode('utf-8'),
                headers={
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': auth_header
                },
                method='POST'
            )

            print(f"🔑 [AUTH] Usando HTTP Basic Auth (public:secret)")

            # Enviar requisição
            print(f"🚀 [HURAPAY] Enviando requisição para API...")
            with urllib.request.urlopen(req, timeout=30) as response:
                response_data = response.read()
                hurapay_response = json.loads(response_data.decode('utf-8'))

                print(f"\n{'='*80}")
                print(f"✅ [HURAPAY] RESPOSTA RECEBIDA")
                print(f"{'='*80}")
                print(f"📋 Status HTTP: {response.status}")
                print(f"📦 Tamanho: {len(response_data)} bytes")
                print(f"📄 Resposta completa:")
                print(json.dumps(hurapay_response, indent=2, ensure_ascii=False))
                print(f"{'='*80}\n")

            # Processar resposta da HuraPay
            # Estrutura real da resposta: {"id": 123, "pix": {"qrcode": "...", "expirationDate": "..."}}
            transaction_id = str(hurapay_response.get('id', 0))  # Converter integer para string

            # O campo correto é 'qrcode' (minúsculo) dentro de 'pix'
            pix_data = hurapay_response.get('pix', {})
            pix_code = pix_data.get('qrcode', '')  # ✅ Campo correto da API HuraPay
            expires_at = pix_data.get('expirationDate', '')

            # Gerar imagem do QR Code a partir do código PIX
            # Usando API externa gratuita (quickchart.io)
            if pix_code:
                pix_qrcode_url = f"https://quickchart.io/qr?text={urllib.parse.quote(pix_code)}&size=300&margin=2"
            else:
                pix_qrcode_url = ""

            print(f"✅ [PIX] PIX gerado com sucesso!")
            print(f"   🆔 Transaction ID: {transaction_id}")
            print(f"   📋 Código PIX: {pix_code[:50] if pix_code else 'ERRO: Código vazio'}...")
            print(f"   🖼️  QR Code URL: {pix_qrcode_url[:80] if pix_qrcode_url else 'N/A'}...")
            print(f"   ⏰ Expira em: {expires_at}\n")

            # Formatar resposta padronizada para o frontend
            response_data = {
                "success": True,
                "transaction_id": transaction_id,
                "pix_code": pix_code,
                "pix_qrcode": pix_qrcode_url,
                "amount": amount_reais,
                "status": "pending",
                "expires_at": expires_at,
                "message": "PIX gerado com sucesso via HuraPay",
                "hurapay_raw": hurapay_response  # Incluir resposta completa para debug
            }

            print(f"{'='*80}")
            print(f"✅ [RESPOSTA] ENVIANDO RESPOSTA AO CLIENTE")
            print(f"{'='*80}")
            print(f"📤 Status: 200 OK")
            print(f"📦 Payload:")
            print(json.dumps({k: v for k, v in response_data.items() if k != 'hurapay_raw'}, indent=2, ensure_ascii=False))
            print(f"{'='*80}\n")

            self.send_response(200)
            self.send_header('Content-Type', 'application/json')
            self.send_header('Access-Control-Allow-Origin', '*')
            self.end_headers()
            self.wfile.write(json.dumps(response_data).encode())

        except HTTPError as e:
            print(f"\n{'='*80}")
            print(f"❌ [ERRO HTTP] FALHA NA REQUISIÇÃO")
            print(f"{'='*80}")
            print(f"🔴 Código HTTP: {e.code}")
            print(f"🔴 Razão: {e.reason}")
            print(f"🔴 URL: {e.url}")
            # Ler corpo da resposta de erro
            try:
                error_body = e.read().decode('utf-8')
                print(f"📋 Corpo do erro:")
                print(error_body)
                error_data = json.loads(error_body)
                print(f"📋 JSON do erro:")
                print(json.dumps(error_data, indent=2, ensure_ascii=False))
            except Exception as parse_err:
                print(f"⚠️  Não foi possível parsear erro: {parse_err}")
                error_data = {"message": str(e)}
            print(f"{'='*80}\n")

            # Se modo de simulação estiver ativo e erro for 401, usar PIX mock
            if HURAPAY_SIMULATION_MODE and e.code == 401:
                print(f"🧪 [MOCK] Credenciais HuraPay inválidas. Usando PIX simulado...")
                mock_response = self.generate_mock_pix(payment_data)
                self.send_response(200)
                self.send_header('Content-Type', 'application/json')
                self.end_headers()
                self.wfile.write(json.dumps(mock_response).encode())
                return

            error_response = {
                "success": False,
                "error": error_data.get('message', str(e)),
                "error_code": e.code,
                "message": "Erro ao processar pagamento com HuraPay"
            }
            self.send_response(e.code)
            self.send_header('Content-Type', 'application/json')
            self.end_headers()
            self.wfile.write(json.dumps(error_response).encode())

        except Exception as e:
            print(f"\n{'='*80}")
            print(f"❌ [ERRO CRÍTICO] EXCEÇÃO NÃO TRATADA")
            print(f"{'='*80}")
            print(f"🔴 Tipo: {type(e).__name__}")
            print(f"🔴 Mensagem: {e}")
            print(f"📋 Traceback completo:")
            import traceback
            traceback.print_exc()
            print(f"{'='*80}\n")

            error_response = {
                "success": False,
                "error": str(e),
                "error_type": type(e).__name__,
                "message": "Erro interno ao processar pagamento"
            }
            self.send_response(500)
            self.send_header('Content-Type', 'application/json')
            self.send_header('Access-Control-Allow-Origin', '*')
            self.end_headers()
            self.wfile.write(json.dumps(error_response).encode())

def run(port=8000):
    server_address = ('', port)
    httpd = HTTPServer(server_address, CORSRequestHandler)
    print(f"🚀 Servidor iniciado em http://localhost:{port}/")
    print(f"📡 Proxy de API de CPF ativo")
    print(f"🔒 CORS habilitado")
    print(f"\nPressione Ctrl+C para parar\n")
    httpd.serve_forever()

if __name__ == '__main__':
    run(8000)
