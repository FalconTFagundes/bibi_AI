from flask import Flask, request, jsonify
from bs4 import BeautifulSoup
import os
import subprocess

app = Flask(__name__)

# Caminho do executável GPT4All CLI (ou gpt4all-lora-quantized.exe no Windows)
gpt4all_exe = os.path.join(os.path.dirname(__file__), "gpt4all-lora-quantized.exe")
modelo_path = os.path.join(os.path.dirname(__file__), "orca-mini-3b-gguf2-q4_0.gguf")

if not os.path.isfile(gpt4all_exe):
    raise FileNotFoundError(f"Executável GPT4All não encontrado em: {gpt4all_exe}")

if not os.path.isfile(modelo_path):
    raise FileNotFoundError(f"Modelo GPT4All não encontrado em: {modelo_path}")

# Função para ler manual HTML e extrair texto
def ler_manual():
    manual_file = os.path.join(os.path.dirname(__file__), "manual.html")
    if not os.path.isfile(manual_file):
        return ""
    with open(manual_file, "r", encoding="utf-8") as f:
        html = f.read()
    soup = BeautifulSoup(html, "html.parser")
    return soup.get_text(separator="\n")

# Divide texto em blocos menores
def chunk_text(text, max_chars=2000):
    chunks = []
    start = 0
    while start < len(text):
        end = start + max_chars
        chunks.append(text[start:end])
        start = end
    return chunks

@app.route("/consulta", methods=["POST"])
def consulta():
    data = request.json
    pergunta = data.get("pergunta", "").strip()
    if not pergunta:
        return jsonify({"resposta": "Pergunta vazia!"})

    manual_text = ler_manual()
    if not manual_text:
        return jsonify({"resposta": "Manual não encontrado ou vazio!"})

    blocos = chunk_text(manual_text, max_chars=2000)
    prompt = "Responda a pergunta usando SOMENTE o conteúdo do manual abaixo. Seja objetivo.\n\n"
    for b in blocos:
        prompt += b + "\n"
    prompt += f"\nPergunta: {pergunta}\nResposta:"

    try:
        # Chama GPT4All CLI
        result = subprocess.run(
            [gpt4all_exe, "-m", modelo_path, "-p", prompt, "--n_predict", "200"],
            capture_output=True, text=True
        )
        resposta = result.stdout.strip()
        return jsonify({"resposta": resposta})
    except Exception as e:
        print("Erro ao gerar resposta:", e)
        return jsonify({"resposta": "Erro ao consultar IA."})

if __name__ == "__main__":
    app.run(host="127.0.0.1", port=5000)
