from zipfile import ZipFile, ZIP_DEFLATED
from pathlib import Path
from datetime import datetime
from xml.sax.saxutils import escape

OUTPUT = Path('testcase_blackbox_raya_e.docx')

TITLE = 'Tabel 4.9 Pengujian BlackBox Master Data Produk'

ROWS = [
    ['1', 'Menambahkan master data produk', 'Memasukkan data produk yang valid\n\na. Produk: Macam telur', 'Sistem akan menerima input', 'Sesuai dengan yang diharapkan', 'Berhasil'],
    ['', '', 'Klik button tambah data', 'Sistem akan menambah data produk', 'Sesuai dengan yang diharapkan', 'Berhasil'],
    ['', '', 'Klik button simpan', 'Sistem akan menyimpan data produk', 'Sesuai dengan yang diharapkan', 'Berhasil'],
    ['SCENARIO', 'Skenario Alternatif'],
    ['2', 'Menambah master data produk tidak valid', 'a. Nama produk tidak diisi', 'Sistem akan menampilkan pesan error "Please fill out this field"', 'Sesuai dengan yang diharapkan', 'Berhasil'],
    ['', '', 'Harga produk tidak diisi', 'Sistem akan menampilkan pesan error validasi', 'Sesuai dengan yang diharapkan', 'Berhasil'],
    ['3', 'Mengubah master data produk', 'Memilih data produk lalu mengubah data', 'Sistem akan menampilkan form edit dan menyimpan perubahan', 'Sesuai dengan yang diharapkan', 'Berhasil'],
    ['4', 'Menghapus master data produk', 'Klik button hapus pada data produk', 'Sistem akan menghapus data produk yang dipilih', 'Sesuai dengan yang diharapkan', 'Berhasil'],
]

COL_WIDTHS = [850, 1500, 1500, 1500, 1300, 950]


def w_p(text='', align=None, bold=False, size=22):
    text = '' if text is None else str(text)
    paras = []
    for part in text.split('\n'):
        jc = f'<w:pPr><w:jc w:val="{align}"/></w:pPr>' if align else ''
        b = '<w:b/>' if bold else ''
        paras.append(
            '<w:p>'
            f'{jc}'
            '<w:r>'
            f'<w:rPr>{b}<w:sz w:val="{size}"/><w:szCs w:val="{size}"/></w:rPr>'
            f'<w:t xml:space="preserve">{escape(part)}</w:t>'
            '</w:r>'
            '</w:p>'
        )
    return ''.join(paras)


def tc(text='', grid_span=1, bold=False, align=None, shade=None):
    span = f'<w:gridSpan w:val="{grid_span}"/>' if grid_span > 1 else ''
    fill = f'<w:shd w:fill="{shade}"/>' if shade else ''
    return (
        '<w:tc>'
        '<w:tcPr>'
        f'{span}'
        '<w:tcW w:w="0" w:type="auto"/>'
        '<w:vAlign w:val="top"/>'
        f'{fill}'
        '</w:tcPr>'
        f'{w_p(text, align=align, bold=bold)}'
        '</w:tc>'
    )


def tr(cells):
    return '<w:tr>' + ''.join(cells) + '</w:tr>'


def build_table():
    grid = ''.join(f'<w:gridCol w:w="{w}"/>' for w in COL_WIDTHS)
    rows = []
    rows.append(tr([
        tc('Test No', bold=True, align='center', shade='EDEDED'),
        tc('Test Case', bold=True, align='center', shade='EDEDED'),
        tc('Input Data', bold=True, align='center', shade='EDEDED'),
        tc('Result', grid_span=2, bold=True, align='center', shade='EDEDED'),
        tc('Status', bold=True, align='center', shade='EDEDED'),
    ]))
    rows.append(tr([
        tc('', shade='EDEDED'),
        tc('', shade='EDEDED'),
        tc('', shade='EDEDED'),
        tc('Expected', bold=True, align='center', shade='EDEDED'),
        tc('Actual', bold=True, align='center', shade='EDEDED'),
        tc('', shade='EDEDED'),
    ]))

    for row in ROWS:
        if row[0] == 'SCENARIO':
            rows.append(tr([tc(row[1], grid_span=6, bold=True, shade='F7F7F7')]))
            continue
        rows.append(tr([
            tc(row[0]),
            tc(row[1]),
            tc(row[2]),
            tc(row[3]),
            tc(row[4]),
            tc(row[5]),
        ]))

    borders = (
        '<w:tblBorders>'
        '<w:top w:val="single" w:sz="8" w:space="0" w:color="000000"/>'
        '<w:left w:val="single" w:sz="8" w:space="0" w:color="000000"/>'
        '<w:bottom w:val="single" w:sz="8" w:space="0" w:color="000000"/>'
        '<w:right w:val="single" w:sz="8" w:space="0" w:color="000000"/>'
        '<w:insideH w:val="single" w:sz="8" w:space="0" w:color="000000"/>'
        '<w:insideV w:val="single" w:sz="8" w:space="0" w:color="000000"/>'
        '</w:tblBorders>'
    )
    return (
        '<w:tbl>'
        '<w:tblPr>'
        '<w:tblW w:w="0" w:type="auto"/>'
        f'{borders}'
        '</w:tblPr>'
        f'<w:tblGrid>{grid}</w:tblGrid>'
        + ''.join(rows) +
        '</w:tbl>'
    )


def document_xml():
    body = (
        w_p(TITLE, align='center', size=24) +
        build_table() +
        '<w:p/>'
        '<w:sectPr>'
        '<w:pgSz w:w="11906" w:h="16838"/>'
        '<w:pgMar w:top="720" w:right="720" w:bottom="720" w:left="720" w:header="360" w:footer="360" w:gutter="0"/>'
        '</w:sectPr>'
    )
    return f'''<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:body>{body}</w:body>
</w:document>'''


def make_docx(path: Path):
    content_types = '''<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
  <Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>
  <Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>
</Types>'''
    rels = '''<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
</Relationships>'''
    core = f'''<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/" xmlns:dcmitype="http://purl.org/dc/dcmitype/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
  <dc:title>{escape(TITLE)}</dc:title>
  <dc:creator>Codex</dc:creator>
  <cp:lastModifiedBy>Codex</cp:lastModifiedBy>
  <dcterms:created xsi:type="dcterms:W3CDTF">{datetime.utcnow().isoformat()}Z</dcterms:created>
  <dcterms:modified xsi:type="dcterms:W3CDTF">{datetime.utcnow().isoformat()}Z</dcterms:modified>
</cp:coreProperties>'''
    app = '''<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes">
  <Application>Microsoft Word</Application>
</Properties>'''
    with ZipFile(path, 'w', ZIP_DEFLATED) as docx:
        docx.writestr('[Content_Types].xml', content_types)
        docx.writestr('_rels/.rels', rels)
        docx.writestr('word/document.xml', document_xml())
        docx.writestr('docProps/core.xml', core)
        docx.writestr('docProps/app.xml', app)


if __name__ == '__main__':
    make_docx(OUTPUT)
    print(f'Created {OUTPUT.resolve()}')
