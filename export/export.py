import pandas as pd
import mysql.connector
from openpyxl import load_workbook
from openpyxl.styles import Font, Alignment, Border, Side
from openpyxl.utils import get_column_letter

# ---- CONFIG DO BANCO ----
config = {
    "host": "127.0.0.1",
    "port": 3306,
    "user": "root",
    "password": "",
    "database": "registro_lavagem_secagem"
}

# ---- QUERY FORMATADA ----
query = """
SELECT 
    s.id_secagem,
    s.data_inicio AS data,
    DATE_FORMAT(
      IF(s.hora_inicio RLIKE '^[0-9]+$',
         MAKETIME(CAST(s.hora_inicio AS UNSIGNED), 0, 0),
         TIME(s.hora_inicio)
      ),
      '%H:%i'
    ) AS hora,
    s.secadora,

    p.nome AS processo,
    o.nome AS operador,

    s.peso_molhado,
    t.valor_tara,
    s.peso,

    s.id_tara

FROM secagem s
INNER JOIN processos p ON p.id_processo = s.id_processo
INNER JOIN operadores o ON o.id_operador = s.id_operador
INNER JOIN tara t ON t.id_tara = s.id_tara

ORDER BY s.data_inicio, hora, s.id_secagem;

"""

# ---- BUSCAR DADOS ----
con = mysql.connector.connect(**config)
df = pd.read_sql(query, con)
con.close()

file_name = "registro_tempo_secagem.xlsx"

# ---- CRIAR ARQUIVO COM UMA ABA POR DIA ----
with pd.ExcelWriter(file_name, engine="openpyxl") as writer:
    for data, grupo in df.groupby("data"):
        grupo.to_excel(writer, sheet_name=str(data), index=False)

# ---- ABRIR PARA FORMATAR ----
wb = load_workbook(file_name)

# ---- Estilos ----
titulo_font = Font(size=16, bold=True)
cabecalho_font = Font(size=12, bold=True)
centro = Alignment(horizontal="center", vertical="center")
borda_fina = Border(
    left=Side(style="thin"),
    right=Side(style="thin"),
    top=Side(style="thin"),
    bottom=Side(style="thin")
)

# ---- APLICAR ESTILOS EM CADA ABA ----
for sheetname in wb.sheetnames:
    ws = wb[sheetname]

    # Número de colunas
    max_col = ws.max_column
    ultima_coluna = get_column_letter(max_col)

    # Inserir linha do título
    ws.insert_rows(1)

    # Mesclar título da coluna A até a última
    ws.merge_cells(f"A1:{ultima_coluna}1")
    cel_titulo = ws["A1"]
    cel_titulo.value = "Registro Tempo Secagem"
    cel_titulo.font = titulo_font
    cel_titulo.alignment = centro

    # Centralizar cabeçalho
    for col in range(1, max_col + 1):
        cell = ws[f"{get_column_letter(col)}2"]
        cell.font = cabecalho_font
        cell.alignment = centro

    # Centralizar e aplicar bordas nas células
    for row in ws.iter_rows(min_row=2, max_row=ws.max_row, max_col=max_col):
        for cell in row:
            cell.alignment = centro
            cell.border = borda_fina

    # Ajustar largura das colunas
    for col in range(1, max_col + 1):
        letra = get_column_letter(col)
        ws.column_dimensions[letra].width = 15

wb.save(file_name)

print("Arquivo gerado com layout profissional!")
