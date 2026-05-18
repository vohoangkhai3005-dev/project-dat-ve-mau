"""
Sinh báo cáo .docx chuyên nghiệp cho dự án DatVe.vn - Laravel MVC + AI Chatbot
"""
from docx import Document
from docx.shared import Pt, Cm, RGBColor, Inches
from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_LINE_SPACING
from docx.enum.table import WD_ALIGN_VERTICAL, WD_TABLE_ALIGNMENT
from docx.oxml.ns import qn, nsmap
from docx.oxml import OxmlElement
from datetime import datetime

OUT_PATH = "/home/user/project-dat-ve/docs/BaoCao_DatVe_Laravel_AI.docx"

# ==================== Helpers ====================
PRIMARY = RGBColor(0x63, 0x66, 0xF1)
SECONDARY = RGBColor(0xEC, 0x48, 0x99)
DARK = RGBColor(0x0F, 0x17, 0x2A)
GRAY = RGBColor(0x64, 0x74, 0x8B)


def set_cell_bg(cell, hex_color):
    tc_pr = cell._tc.get_or_add_tcPr()
    shd = OxmlElement('w:shd')
    shd.set(qn('w:val'), 'clear')
    shd.set(qn('w:color'), 'auto')
    shd.set(qn('w:fill'), hex_color)
    tc_pr.append(shd)


def add_page_break(doc):
    doc.add_page_break()


def style_heading(para, size=14, color=DARK, bold=True, align=WD_ALIGN_PARAGRAPH.LEFT):
    para.alignment = align
    for run in para.runs:
        run.font.name = 'Be Vietnam Pro'
        run.font.size = Pt(size)
        run.font.color.rgb = color
        run.font.bold = bold


def add_paragraph(doc, text, size=11, bold=False, italic=False, align=WD_ALIGN_PARAGRAPH.JUSTIFY,
                  color=None, indent=None, space_after=6):
    p = doc.add_paragraph()
    p.alignment = align
    if indent:
        p.paragraph_format.first_line_indent = Cm(indent)
    p.paragraph_format.space_after = Pt(space_after)
    p.paragraph_format.line_spacing = 1.4
    run = p.add_run(text)
    run.font.name = 'Be Vietnam Pro'
    run.font.size = Pt(size)
    run.font.bold = bold
    run.font.italic = italic
    if color:
        run.font.color.rgb = color
    return p


def add_heading_1(doc, text):
    p = doc.add_paragraph()
    run = p.add_run(text)
    run.font.name = 'Be Vietnam Pro'
    run.font.size = Pt(20)
    run.font.bold = True
    run.font.color.rgb = PRIMARY
    p.paragraph_format.space_before = Pt(18)
    p.paragraph_format.space_after = Pt(12)
    # Đường gạch dưới
    pPr = p._p.get_or_add_pPr()
    pBdr = OxmlElement('w:pBdr')
    bottom = OxmlElement('w:bottom')
    bottom.set(qn('w:val'), 'single')
    bottom.set(qn('w:sz'), '12')
    bottom.set(qn('w:space'), '4')
    bottom.set(qn('w:color'), '6366F1')
    pBdr.append(bottom)
    pPr.append(pBdr)


def add_heading_2(doc, text):
    p = doc.add_paragraph()
    run = p.add_run(text)
    run.font.name = 'Be Vietnam Pro'
    run.font.size = Pt(15)
    run.font.bold = True
    run.font.color.rgb = SECONDARY
    p.paragraph_format.space_before = Pt(14)
    p.paragraph_format.space_after = Pt(8)


def add_heading_3(doc, text):
    p = doc.add_paragraph()
    run = p.add_run(text)
    run.font.name = 'Be Vietnam Pro'
    run.font.size = Pt(12)
    run.font.bold = True
    run.font.color.rgb = DARK
    p.paragraph_format.space_before = Pt(10)
    p.paragraph_format.space_after = Pt(6)


def add_code_block(doc, code, language='php'):
    p = doc.add_paragraph()
    p.paragraph_format.left_indent = Cm(0.3)
    p.paragraph_format.right_indent = Cm(0.3)
    p.paragraph_format.space_after = Pt(8)
    pPr = p._p.get_or_add_pPr()

    # Background shading
    shd = OxmlElement('w:shd')
    shd.set(qn('w:val'), 'clear')
    shd.set(qn('w:fill'), 'F1F5F9')
    pPr.append(shd)

    # Border
    pBdr = OxmlElement('w:pBdr')
    for side in ['top', 'bottom', 'left', 'right']:
        b = OxmlElement(f'w:{side}')
        b.set(qn('w:val'), 'single')
        b.set(qn('w:sz'), '4')
        b.set(qn('w:color'), 'CBD5E1')
        b.set(qn('w:space'), '4')
        pBdr.append(b)
    pPr.append(pBdr)

    run = p.add_run(code)
    run.font.name = 'Consolas'
    run.font.size = Pt(9)
    run.font.color.rgb = RGBColor(0x1E, 0x29, 0x3B)


def add_bullets(doc, items, bold_first=False):
    for item in items:
        p = doc.add_paragraph(style='List Bullet')
        p.paragraph_format.space_after = Pt(3)
        if isinstance(item, tuple):
            r1 = p.add_run(item[0])
            r1.font.bold = True
            r1.font.name = 'Be Vietnam Pro'
            r1.font.size = Pt(11)
            r2 = p.add_run(' ' + item[1])
            r2.font.name = 'Be Vietnam Pro'
            r2.font.size = Pt(11)
        else:
            run = p.add_run(item)
            run.font.name = 'Be Vietnam Pro'
            run.font.size = Pt(11)


def add_table(doc, headers, rows, header_color='6366F1'):
    table = doc.add_table(rows=1 + len(rows), cols=len(headers))
    table.style = 'Light Grid Accent 1'
    table.alignment = WD_TABLE_ALIGNMENT.CENTER

    # Header
    hdr_cells = table.rows[0].cells
    for i, h in enumerate(headers):
        hdr_cells[i].text = ''
        set_cell_bg(hdr_cells[i], header_color)
        p = hdr_cells[i].paragraphs[0]
        run = p.add_run(h)
        run.font.bold = True
        run.font.color.rgb = RGBColor(0xFF, 0xFF, 0xFF)
        run.font.name = 'Be Vietnam Pro'
        run.font.size = Pt(10)

    # Rows
    for r_idx, row in enumerate(rows, 1):
        cells = table.rows[r_idx].cells
        for i, val in enumerate(row):
            cells[i].text = ''
            p = cells[i].paragraphs[0]
            run = p.add_run(str(val))
            run.font.name = 'Be Vietnam Pro'
            run.font.size = Pt(10)
            if r_idx % 2 == 0:
                set_cell_bg(cells[i], 'F8FAFC')
    return table


def add_ui_mockup(doc, title, description, content_lines):
    """Vẽ một khối giả lập giao diện trang web."""
    add_heading_3(doc, title)
    add_paragraph(doc, description, italic=True, color=GRAY, space_after=4)

    # Bảng 1 cột giả lập trình duyệt
    table = doc.add_table(rows=2, cols=1)
    table.alignment = WD_TABLE_ALIGNMENT.CENTER

    # Browser bar
    bar = table.rows[0].cells[0]
    set_cell_bg(bar, '0F172A')
    p = bar.paragraphs[0]
    p.alignment = WD_ALIGN_PARAGRAPH.LEFT
    run = p.add_run('  ● ● ●     https://datve.vn' + ('/' if not title.endswith('Trang chủ') else ''))
    run.font.color.rgb = RGBColor(0xFF, 0xFF, 0xFF)
    run.font.name = 'Consolas'
    run.font.size = Pt(9)

    # Content
    body = table.rows[1].cells[0]
    set_cell_bg(body, 'FFFFFF')
    body.paragraphs[0].text = ''
    for line in content_lines:
        p = body.add_paragraph()
        p.paragraph_format.space_after = Pt(3)
        if line.startswith('# '):
            r = p.add_run(line[2:])
            r.font.bold = True
            r.font.size = Pt(14)
            r.font.color.rgb = PRIMARY
        elif line.startswith('## '):
            r = p.add_run(line[3:])
            r.font.bold = True
            r.font.size = Pt(12)
            r.font.color.rgb = DARK
        elif line.startswith('> '):
            r = p.add_run(line[2:])
            r.font.italic = True
            r.font.size = Pt(10)
            r.font.color.rgb = GRAY
        elif line.startswith('[BTN]'):
            r = p.add_run('[ ' + line[5:].strip() + ' ]')
            r.font.bold = True
            r.font.size = Pt(11)
            r.font.color.rgb = RGBColor(0xFF, 0xFF, 0xFF)
            shd = OxmlElement('w:shd')
            shd.set(qn('w:val'), 'clear')
            shd.set(qn('w:fill'), '6366F1')
            p._p.get_or_add_pPr().append(shd)
        elif line.startswith('[CARD]'):
            r = p.add_run('▢ ' + line[6:].strip())
            r.font.size = Pt(10)
            r.font.color.rgb = DARK
        else:
            r = p.add_run(line)
            r.font.size = Pt(10)
            r.font.color.rgb = RGBColor(0x33, 0x41, 0x55)
        r.font.name = 'Be Vietnam Pro'


# ==================== Build document ====================
doc = Document()

# Set default font
style = doc.styles['Normal']
style.font.name = 'Be Vietnam Pro'
style.font.size = Pt(11)

# Set margin
for section in doc.sections:
    section.top_margin = Cm(2.2)
    section.bottom_margin = Cm(2.2)
    section.left_margin = Cm(2.5)
    section.right_margin = Cm(2.2)

# ==================== TRANG BÌA ====================
for _ in range(2):
    p = doc.add_paragraph()
    p.paragraph_format.space_after = Pt(0)

p = doc.add_paragraph()
p.alignment = WD_ALIGN_PARAGRAPH.CENTER
run = p.add_run('TRƯỜNG ĐẠI HỌC CÔNG NGHỆ\nKHOA CÔNG NGHỆ THÔNG TIN')
run.font.name = 'Be Vietnam Pro'
run.font.size = Pt(13)
run.font.bold = True

p = doc.add_paragraph()
p.alignment = WD_ALIGN_PARAGRAPH.CENTER
run = p.add_run('━━━━━━━━━━━━━━━━━━━━')
run.font.color.rgb = PRIMARY

for _ in range(3):
    doc.add_paragraph()

p = doc.add_paragraph()
p.alignment = WD_ALIGN_PARAGRAPH.CENTER
run = p.add_run('BÁO CÁO ĐỒ ÁN')
run.font.name = 'Be Vietnam Pro'
run.font.size = Pt(18)
run.font.bold = True
run.font.color.rgb = GRAY

p = doc.add_paragraph()
p.alignment = WD_ALIGN_PARAGRAPH.CENTER
run = p.add_run('XÂY DỰNG HỆ THỐNG\nĐẶT VÉ TRỰC TUYẾN')
run.font.name = 'Be Vietnam Pro'
run.font.size = Pt(28)
run.font.bold = True
run.font.color.rgb = PRIMARY

p = doc.add_paragraph()
p.alignment = WD_ALIGN_PARAGRAPH.CENTER
run = p.add_run('TÍCH HỢP AI CHATBOT')
run.font.name = 'Be Vietnam Pro'
run.font.size = Pt(22)
run.font.bold = True
run.font.color.rgb = SECONDARY

p = doc.add_paragraph()
p.alignment = WD_ALIGN_PARAGRAPH.CENTER
run = p.add_run('Sử dụng Laravel 11 Framework & Anthropic Claude API')
run.font.name = 'Be Vietnam Pro'
run.font.size = Pt(13)
run.font.italic = True
run.font.color.rgb = GRAY

for _ in range(4):
    doc.add_paragraph()

# Bảng thông tin
info_table = doc.add_table(rows=4, cols=2)
info_table.alignment = WD_TABLE_ALIGNMENT.CENTER
info_data = [
    ('Tên dự án:', 'DatVe.vn - Online Ticket Booking System'),
    ('Framework:', 'Laravel 11 (PHP 8.2) - Mô hình MVC'),
    ('Công nghệ AI:', 'Anthropic Claude (claude-sonnet-4-6)'),
    ('Ngày báo cáo:', datetime.now().strftime('%d/%m/%Y')),
]
for i, (label, value) in enumerate(info_data):
    info_table.rows[i].cells[0].text = ''
    info_table.rows[i].cells[1].text = ''
    p1 = info_table.rows[i].cells[0].paragraphs[0]
    r1 = p1.add_run(label)
    r1.font.bold = True
    r1.font.size = Pt(11)
    p2 = info_table.rows[i].cells[1].paragraphs[0]
    r2 = p2.add_run(value)
    r2.font.size = Pt(11)

for _ in range(3):
    doc.add_paragraph()

p = doc.add_paragraph()
p.alignment = WD_ALIGN_PARAGRAPH.CENTER
run = p.add_run(f'Hà Nội - {datetime.now().year}')
run.font.size = Pt(12)
run.font.italic = True

add_page_break(doc)

# ==================== MỤC LỤC ====================
add_heading_1(doc, 'MỤC LỤC')

toc_items = [
    ('Chương 1. Tổng quan dự án', '3'),
    ('   1.1. Giới thiệu', '3'),
    ('   1.2. Mục tiêu', '3'),
    ('   1.3. Phạm vi và đối tượng người dùng', '4'),
    ('Chương 2. Công nghệ sử dụng', '5'),
    ('   2.1. Laravel 11 Framework', '5'),
    ('   2.2. Anthropic Claude AI', '6'),
    ('   2.3. Cơ sở dữ liệu & cổng thanh toán', '6'),
    ('Chương 3. Kiến trúc hệ thống MVC', '7'),
    ('   3.1. Sơ đồ tổng thể', '7'),
    ('   3.2. Tầng Model', '8'),
    ('   3.3. Tầng View', '9'),
    ('   3.4. Tầng Controller', '10'),
    ('   3.5. Service Layer', '11'),
    ('Chương 4. Thiết kế cơ sở dữ liệu', '12'),
    ('   4.1. Sơ đồ ERD', '12'),
    ('   4.2. Mô tả các bảng', '13'),
    ('Chương 5. Tích hợp AI Chatbot', '15'),
    ('   5.1. Kiến trúc chatbot', '15'),
    ('   5.2. Quy trình xử lý hội thoại', '16'),
    ('   5.3. Mã nguồn dịch vụ AI', '17'),
    ('Chương 6. Tính năng & giao diện', '19'),
    ('   6.1. Trang chủ', '19'),
    ('   6.2. Chi tiết sự kiện', '20'),
    ('   6.3. Đặt vé & thanh toán', '21'),
    ('   6.4. Quản trị', '22'),
    ('Chương 7. Bảo mật & hiệu năng', '23'),
    ('Chương 8. Hướng dẫn cài đặt & triển khai', '24'),
    ('Chương 9. Kết luận & hướng phát triển', '25'),
]
for title, page in toc_items:
    p = doc.add_paragraph()
    p.paragraph_format.tab_stops.add_tab_stop(Cm(15.5), WD_ALIGN_PARAGRAPH.RIGHT, leader=1)
    p.paragraph_format.space_after = Pt(3)
    r = p.add_run(title)
    r.font.size = Pt(11)
    r.font.bold = title.startswith('Chương')
    p.add_run('\t' + page).font.size = Pt(11)

add_page_break(doc)

# ==================== CHƯƠNG 1 ====================
add_heading_1(doc, 'CHƯƠNG 1. TỔNG QUAN DỰ ÁN')

add_heading_2(doc, '1.1. Giới thiệu')
add_paragraph(doc,
    "Trong bối cảnh chuyển đổi số ngành giải trí và sự kiện tại Việt Nam đang diễn ra mạnh mẽ, việc xây dựng "
    "một hệ thống đặt vé trực tuyến thân thiện, hiệu quả và tích hợp các công nghệ trí tuệ nhân tạo (AI) là một "
    "nhu cầu thực tế. Dự án DatVe.vn được phát triển nhằm cung cấp giải pháp đặt vé toàn diện cho các loại "
    "sự kiện như concert, sân khấu, thể thao, workshop và festival, đồng thời ứng dụng AI Chatbot để hỗ trợ "
    "khách hàng tra cứu thông tin và đặt vé bằng ngôn ngữ tự nhiên.",
    indent=0.6)
add_paragraph(doc,
    "Hệ thống được tái cấu trúc từ một dự án PHP thuần (vibe-code) thành mô hình MVC chuẩn trên nền Laravel 11 - "
    "framework PHP phổ biến và mạnh mẽ nhất hiện nay. Tích hợp Anthropic Claude API mang đến trải nghiệm trợ lý "
    "ảo hiểu tiếng Việt, có khả năng truy vấn dữ liệu thật của hệ thống để đưa ra gợi ý chính xác.",
    indent=0.6)

add_heading_2(doc, '1.2. Mục tiêu của dự án')
add_bullets(doc, [
    ('Mục tiêu nghiệp vụ:', "Cung cấp nền tảng đặt vé trực tuyến cho phép người dùng tìm kiếm, lựa chọn, đặt vé và thanh toán nhanh chóng cho các sự kiện đa dạng."),
    ('Mục tiêu kỹ thuật:', "Tổ chức lại mã nguồn thành mô hình MVC chuẩn trên Laravel 11, đảm bảo tính bảo trì, mở rộng và an toàn."),
    ('Mục tiêu AI:', "Tích hợp Claude AI làm trợ lý ảo, hỗ trợ khách hàng 24/7 bằng tiếng Việt tự nhiên với ngữ cảnh thực từ cơ sở dữ liệu."),
    ('Mục tiêu trải nghiệm:', "Thiết kế giao diện hiện đại, đáp ứng tốt trên mọi thiết bị, tốc độ tải nhanh và quy trình đặt vé trong 3 bước."),
    ('Mục tiêu thương mại:', "Hỗ trợ nhiều cổng thanh toán phổ biến tại Việt Nam (VNPay, MoMo) và cung cấp công cụ quản trị toàn diện cho ban tổ chức."),
])

add_heading_2(doc, '1.3. Phạm vi và đối tượng người dùng')
add_paragraph(doc, "Hệ thống phục vụ ba nhóm đối tượng chính:", bold=True)

users_table = add_table(doc,
    ['Nhóm', 'Vai trò', 'Quyền hạn chính'],
    [
        ['Khách hàng', 'Người mua vé', 'Tìm kiếm sự kiện, đặt vé, thanh toán, xem lịch sử đặt vé, trò chuyện với AI'],
        ['Quản trị viên', 'Quản lý hệ thống', 'CRUD sự kiện, theo dõi đặt vé, quản lý người dùng, xem báo cáo doanh thu'],
        ['Nhân viên CSKH', 'Hỗ trợ khách', 'Tra cứu đơn đặt vé, hỗ trợ hủy/đổi vé'],
    ])

add_page_break(doc)

# ==================== CHƯƠNG 2 ====================
add_heading_1(doc, 'CHƯƠNG 2. CÔNG NGHỆ SỬ DỤNG')

add_heading_2(doc, '2.1. Laravel 11 Framework')
add_paragraph(doc,
    "Laravel là PHP framework phát triển web phổ biến hàng đầu thế giới, được lựa chọn cho dự án nhờ:",
    indent=0.6)
add_bullets(doc, [
    ('Kiến trúc MVC rõ ràng:', "Tách biệt Model, View và Controller giúp mã nguồn dễ bảo trì."),
    ('Eloquent ORM:', "Tương tác cơ sở dữ liệu trực quan, hỗ trợ quan hệ giữa các bảng dễ dàng."),
    ('Blade templating:', "Hệ thống template mạnh mẽ, hỗ trợ kế thừa và component."),
    ('Hệ sinh thái phong phú:', "Sanctum (auth), Queue, Cache, Mail, Validation tích hợp sẵn."),
    ('Bảo mật:', "Mặc định bảo vệ khỏi CSRF, SQL Injection, XSS, Mass Assignment."),
])

add_heading_3(doc, 'Bảng phiên bản công nghệ chính')
add_table(doc,
    ['Công nghệ', 'Phiên bản', 'Vai trò'],
    [
        ['PHP', '8.2+', 'Ngôn ngữ lập trình backend'],
        ['Laravel', '11.x', 'Web framework chính'],
        ['MySQL', '8.0', 'Cơ sở dữ liệu chính'],
        ['Sanctum', '4.0', 'API authentication'],
        ['Guzzle', '7.8', 'HTTP client gọi Claude API'],
        ['Blade', 'Built-in', 'Template engine'],
        ['Bootstrap Icons', '1.11', 'Bộ icon giao diện'],
    ])

add_heading_2(doc, '2.2. Anthropic Claude AI')
add_paragraph(doc,
    "Hệ thống sử dụng Claude Sonnet 4.6 từ Anthropic làm bộ não cho chatbot. Claude được lựa chọn nhờ:",
    indent=0.6)
add_bullets(doc, [
    "Hiểu tiếng Việt rất tốt, có khả năng diễn đạt tự nhiên.",
    "Hỗ trợ ngữ cảnh dài (context window 200K tokens) - phù hợp cho hội thoại nhiều lượt.",
    "Khả năng tuân thủ chỉ dẫn (system prompt) tốt, giảm hallucination.",
    "API ổn định, tốc độ phản hồi nhanh (< 2 giây).",
    "Cho phép tích hợp tool use (function calling) trong các phiên bản nâng cao.",
])

add_heading_2(doc, '2.3. Cơ sở dữ liệu và cổng thanh toán')
add_bullets(doc, [
    ('MySQL 8:', "Lưu trữ chính cho dữ liệu sự kiện, người dùng, đặt vé và lịch sử chat."),
    ('VNPay:', "Cổng thanh toán phổ biến tại Việt Nam, hỗ trợ ATM/Visa/QR Banking."),
    ('MoMo:', "Ví điện tử hàng đầu Việt Nam, tích hợp qua API chính thức."),
    ('Redis (khuyến nghị production):', "Cache session, queue và rate-limit chatbot."),
])

add_page_break(doc)

# ==================== CHƯƠNG 3 ====================
add_heading_1(doc, 'CHƯƠNG 3. KIẾN TRÚC HỆ THỐNG MVC')

add_heading_2(doc, '3.1. Sơ đồ kiến trúc tổng thể')
add_paragraph(doc,
    "Hệ thống được tổ chức theo mô hình MVC (Model - View - Controller) của Laravel, bổ sung Service Layer "
    "để tách logic nghiệp vụ phức tạp khỏi Controller.",
    indent=0.6)

# ASCII art kiến trúc
arch_diagram = """┌─────────────────────────────────────────────────────────────┐
│                  TRÌNH DUYỆT / MOBILE APP                   │
└────────────────────────┬────────────────────────────────────┘
                         │ HTTP Request
                         ▼
┌─────────────────────────────────────────────────────────────┐
│                  ROUTES (web.php, api.php)                  │
│           Định tuyến → Middleware → Controller              │
└────────────────────────┬────────────────────────────────────┘
                         ▼
┌─────────────────────────────────────────────────────────────┐
│                       CONTROLLERS                           │
│  HomeController · EventController · BookingController       │
│  ChatbotController · AuthController · PaymentController     │
└──────────┬─────────────────────────────┬────────────────────┘
           ▼                             ▼
┌────────────────────┐         ┌─────────────────────────────┐
│  SERVICE LAYER     │         │       BLADE VIEWS           │
│  BookingService    │         │  layouts · components · ... │
│  AiChatbotService  │         │   (Trả HTML cho client)     │
│  PaymentService    │         └─────────────────────────────┘
└──────────┬─────────┘                       ▲
           ▼                                 │
┌─────────────────────────────────────────┐  │
│              ELOQUENT MODELS            │──┘
│ User · Event · Ticket · Booking · ...   │
└──────────┬──────────────────────────────┘
           ▼
┌─────────────────────────────────────────────────────────────┐
│                 MySQL 8 · DATABASE                          │
└─────────────────────────────────────────────────────────────┘

           ┌───────── External Services ──────────┐
           │  Anthropic Claude API · VNPay · MoMo │
           └──────────────────────────────────────┘"""
add_code_block(doc, arch_diagram)

add_heading_2(doc, '3.2. Tầng Model (M)')
add_paragraph(doc,
    "Models đại diện cho thực thể nghiệp vụ và thao tác với cơ sở dữ liệu thông qua Eloquent ORM. "
    "Mỗi model kế thừa class Model của Laravel.",
    indent=0.6)

add_table(doc,
    ['Model', 'File', 'Trách nhiệm'],
    [
        ['User', 'app/Models/User.php', 'Người dùng (khách hàng, admin, nhân viên)'],
        ['Event', 'app/Models/Event.php', 'Sự kiện (concert, kịch, thể thao...)'],
        ['Ticket', 'app/Models/Ticket.php', 'Loại vé thuộc sự kiện (VIP, Standard, Economy)'],
        ['Booking', 'app/Models/Booking.php', 'Đơn đặt vé của khách hàng'],
        ['BookingItem', 'app/Models/BookingItem.php', 'Chi tiết từng dòng vé trong đơn'],
        ['Seat', 'app/Models/Seat.php', 'Ghế ngồi (cho sự kiện có sơ đồ chỗ)'],
        ['ChatMessage', 'app/Models/ChatMessage.php', 'Lịch sử hội thoại với AI'],
    ])

add_heading_3(doc, 'Ví dụ: Eloquent Model Event với quan hệ và scope')
add_code_block(doc, '''class Event extends Model
{
    protected $fillable = [
        'title','slug','description','category','venue','city',
        'start_date','end_date','min_price','max_price',
        'total_seats','available_seats','is_featured',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date'   => 'datetime',
        'is_featured'=> 'boolean',
    ];

    // Quan hệ 1-N với loại vé
    public function tickets()  { return $this->hasMany(Ticket::class); }
    public function bookings() { return $this->hasMany(Booking::class); }

    // Query scope tái sử dụng
    public function scopeFeatured($q) { return $q->where('is_featured', true); }
    public function scopeUpcoming($q) { return $q->where('start_date','>=',now()); }

    public function isSoldOut(): bool { return $this->available_seats <= 0; }
}''')

add_heading_2(doc, '3.3. Tầng View (V)')
add_paragraph(doc,
    "Views sử dụng Blade - template engine của Laravel - cho phép viết HTML kết hợp PHP một cách an toàn "
    "và rõ ràng. Tổ chức views theo từng module:",
    indent=0.6)

add_table(doc,
    ['Thư mục', 'Mô tả'],
    [
        ['resources/views/layouts/', 'Layout chung (app.blade.php) chứa header, footer, chatbot widget'],
        ['resources/views/components/', 'Component tái sử dụng: event-card, chatbot-widget'],
        ['resources/views/events/', 'Danh sách, chi tiết, tìm kiếm sự kiện'],
        ['resources/views/bookings/', 'Trang đặt vé, xác nhận, vé của tôi'],
        ['resources/views/auth/', 'Đăng nhập, đăng ký'],
        ['resources/views/admin/', 'Dashboard quản trị, quản lý sự kiện'],
    ])

add_heading_3(doc, 'Ví dụ Blade view: trang chủ với @yield và @include')
add_code_block(doc, '''@extends('layouts.app')

@section('content')
<section class="hero">
  <h1>Sự kiện đỉnh cao, <span>đặt vé chỉ trong giây lát</span></h1>
  <form action="{{ route('search') }}" method="get" class="hero-search">
    <input name="q" placeholder="Tìm tên sự kiện, nghệ sĩ...">
    <button class="btn btn-primary">Tìm kiếm</button>
  </form>
</section>

<section class="container">
  <h2>Sự kiện nổi bật</h2>
  <div class="event-grid">
    @foreach($featuredEvents as $event)
      @include('components.event-card', ['event' => $event])
    @endforeach
  </div>
</section>
@endsection''')

add_heading_2(doc, '3.4. Tầng Controller (C)')
add_paragraph(doc,
    "Controllers nhận request từ Route, ủy quyền cho Service hoặc Model xử lý nghiệp vụ, sau đó trả về View "
    "hoặc JSON. Controllers được tổ chức theo namespace rõ ràng:",
    indent=0.6)

add_table(doc,
    ['Controller', 'Endpoint chính', 'Mô tả'],
    [
        ['HomeController', 'GET /', 'Trang chủ, tìm kiếm'],
        ['EventController', 'GET /events/{slug}', 'Hiển thị danh sách và chi tiết sự kiện'],
        ['BookingController', 'POST /bookings/store', 'Tạo đơn đặt vé, xác nhận, hủy'],
        ['ChatbotController', 'POST /chatbot/send', 'Gửi tin nhắn cho AI, trả lời'],
        ['AuthController', 'POST /login, /register', 'Đăng nhập, đăng ký, đăng xuất'],
        ['PaymentController', 'POST /payment/vnpay/create', 'Tạo URL thanh toán, xử lý callback'],
        ['Admin\\DashboardController', 'GET /admin/dashboard', 'Dashboard quản trị'],
    ])

add_heading_3(doc, 'Ví dụ: BookingController.store() - tạo đơn đặt vé')
add_code_block(doc, '''public function store(Request $request)
{
    $data = $request->validate([
        'event_id' => 'required|exists:events,id',
        'tickets' => 'required|array|min:1',
        'tickets.*.ticket_id' => 'required|exists:tickets,id',
        'tickets.*.quantity'  => 'required|integer|min:1|max:10',
        'customer_name'  => 'required|string|max:120',
        'customer_email' => 'required|email|max:120',
        'customer_phone' => 'required|string|max:20',
        'payment_method' => 'required|in:vnpay,momo,cash',
    ]);

    try {
        $booking = $this->bookingService->createBooking(Auth::user(), $data);
        return redirect()->route('bookings.confirmation', $booking->code)
            ->with('success', 'Đặt vé thành công! Mã: ' . $booking->code);
    } catch (\\Throwable $e) {
        return back()->withInput()->with('error', $e->getMessage());
    }
}''')

add_heading_2(doc, '3.5. Service Layer - Tầng nghiệp vụ')
add_paragraph(doc,
    "Để tránh Controller phình to và khó test, chúng tôi tách logic nghiệp vụ phức tạp vào Service classes:",
    indent=0.6)
add_bullets(doc, [
    ('BookingService:', "Đóng gói logic tạo đơn đặt vé trong giao dịch DB nguyên tử, khóa hàng vé để tránh race condition khi nhiều người cùng đặt một lúc."),
    ('AiChatbotService:', "Phát hiện ý định, truy vấn dữ liệu sự kiện từ DB, xây dựng system prompt và gọi Claude API."),
    ('PaymentGatewayService:', "Tạo URL thanh toán cho VNPay/MoMo, xác thực chữ ký HMAC khi nhận callback."),
])

add_page_break(doc)

# ==================== CHƯƠNG 4 ====================
add_heading_1(doc, 'CHƯƠNG 4. THIẾT KẾ CƠ SỞ DỮ LIỆU')

add_heading_2(doc, '4.1. Sơ đồ quan hệ thực thể (ERD)')
erd = """┌─────────────┐         ┌──────────────┐         ┌──────────────┐
│    USERS    │ 1     N │   BOOKINGS   │ N     1 │    EVENTS    │
├─────────────┤◄────────┤              ├─────────►├──────────────┤
│ id          │         │ id           │         │ id           │
│ name        │         │ code         │         │ title        │
│ email       │         │ user_id (FK) │         │ slug         │
│ phone       │         │ event_id (FK)│         │ category     │
│ password    │         │ total_amount │         │ venue, city  │
│ role        │         │ status       │         │ start_date   │
└──────┬──────┘         │ paid_at      │         │ min_price    │
       │                └──────┬───────┘         │ max_price    │
       │                       │ 1               │ total_seats  │
       │                       │                 │ available... │
       │                       │ N               └──────┬───────┘
       │                ┌──────▼────────┐               │
       │                │ BOOKING_ITEMS │               │ 1
       │                ├───────────────┤               │
       │                │ booking_id    │               │
       │                │ ticket_id (FK)├───────┐       │ N
       │                │ quantity      │       │  ┌────▼─────────┐
       │                │ unit_price    │       │  │   TICKETS    │
       │                │ subtotal      │       │  ├──────────────┤
       │                └───────────────┘       └──┤ id           │
       │                                          │ event_id (FK) │
       │ 1                                         │ type          │
       │                                          │ name          │
       │ N                                         │ price         │
┌──────▼────────────┐                              │ quantity, sold│
│  CHAT_MESSAGES    │                              │ color         │
├───────────────────┤                              └───────────────┘
│ id                │
│ user_id (FK,null) │
│ session_id        │
│ role (u/a/system) │
│ content (LONGTEXT)│
│ metadata (JSON)   │
│ tokens_used       │
└───────────────────┘"""
add_code_block(doc, erd)

add_heading_2(doc, '4.2. Mô tả chi tiết các bảng')

add_heading_3(doc, 'Bảng users - Người dùng')
add_table(doc,
    ['Cột', 'Kiểu', 'Mô tả'],
    [
        ['id', 'BIGINT UNSIGNED', 'Khóa chính, tự tăng'],
        ['name', 'VARCHAR(120)', 'Họ tên đầy đủ'],
        ['email', 'VARCHAR(120) UNIQUE', 'Email đăng nhập'],
        ['phone', 'VARCHAR(20)', 'Số điện thoại liên hệ'],
        ['password', 'VARCHAR(255)', 'Mật khẩu đã hash (bcrypt)'],
        ['role', 'ENUM', "customer | admin | staff"],
        ['email_verified_at', 'TIMESTAMP', 'Thời điểm xác minh email'],
        ['created_at, updated_at', 'TIMESTAMP', 'Mốc thời gian tạo/cập nhật'],
    ])

add_heading_3(doc, 'Bảng events - Sự kiện')
add_table(doc,
    ['Cột', 'Kiểu', 'Mô tả'],
    [
        ['id', 'BIGINT UNSIGNED', 'Khóa chính'],
        ['title', 'VARCHAR(200)', 'Tên sự kiện'],
        ['slug', 'VARCHAR(220) UNIQUE', 'URL thân thiện'],
        ['description', 'LONGTEXT', 'Mô tả chi tiết'],
        ['category', 'VARCHAR(50)', 'concert, theater, sports, workshop...'],
        ['venue, city, address', 'VARCHAR', 'Địa điểm tổ chức'],
        ['start_date, end_date', 'DATETIME', 'Thời gian bắt đầu/kết thúc'],
        ['min_price, max_price', 'DECIMAL(12,2)', 'Khoảng giá vé'],
        ['total_seats, available_seats', 'INT', 'Tổng / còn lại'],
        ['is_featured', 'BOOLEAN', 'Sự kiện nổi bật?'],
        ['status', 'ENUM', 'active | paused | cancelled'],
    ])

add_heading_3(doc, 'Bảng bookings - Đơn đặt vé')
add_table(doc,
    ['Cột', 'Kiểu', 'Mô tả'],
    [
        ['id', 'BIGINT', 'Khóa chính'],
        ['code', 'VARCHAR(30) UNIQUE', 'Mã đơn (DV261218ABCXYZ)'],
        ['user_id', 'FK → users.id', 'Khách đặt vé'],
        ['event_id', 'FK → events.id', 'Sự kiện'],
        ['total_amount', 'DECIMAL(14,2)', 'Tổng tiền'],
        ['payment_method', 'ENUM', 'vnpay | momo | cash'],
        ['status', 'ENUM', 'pending | paid | cancelled | refunded'],
        ['paid_at', 'TIMESTAMP', 'Thời điểm thanh toán thành công'],
    ])

add_heading_3(doc, 'Bảng chat_messages - Lịch sử chat AI')
add_table(doc,
    ['Cột', 'Kiểu', 'Mô tả'],
    [
        ['id', 'BIGINT', 'Khóa chính'],
        ['user_id', 'FK → users (nullable)', 'Người dùng (NULL = khách)'],
        ['session_id', 'VARCHAR(64)', 'ID phiên hội thoại (UUID)'],
        ['role', 'ENUM', 'user | assistant | system'],
        ['content', 'LONGTEXT', 'Nội dung tin nhắn'],
        ['metadata', 'JSON', 'Intent, model, suggestions...'],
        ['tokens_used', 'INT', 'Số token tiêu thụ cho mỗi lần gọi'],
    ])

add_page_break(doc)

# ==================== CHƯƠNG 5 ====================
add_heading_1(doc, 'CHƯƠNG 5. TÍCH HỢP AI CHATBOT')

add_heading_2(doc, '5.1. Kiến trúc Chatbot')
add_paragraph(doc,
    "Chatbot được thiết kế theo mô hình RAG (Retrieval-Augmented Generation) đơn giản: trước khi gọi Claude AI, "
    "hệ thống tự động phát hiện ý định và truy xuất dữ liệu sự kiện liên quan từ MySQL để đưa vào context. "
    "Điều này giúp Claude trả lời chính xác thông tin thực tế, tránh hallucination.",
    indent=0.6)

chatbot_arch = """┌───────────────────────────────────────────────────────────┐
│  1. NGƯỜI DÙNG: "Concert ở Hà Nội cuối tháng này?"         │
└─────────────────────────┬─────────────────────────────────┘
                          ▼
┌───────────────────────────────────────────────────────────┐
│ 2. ChatbotController: validate + lưu DB + tạo session_id  │
└─────────────────────────┬─────────────────────────────────┘
                          ▼
┌───────────────────────────────────────────────────────────┐
│ 3. AiChatbotService::ask()                                │
│    a) detectIntent() → "event_search"                     │
│    b) extractKeyword() → "concert hà nội"                 │
│    c) Eloquent query → top 5 events liên quan             │
│    d) buildSystemPrompt() chèn JSON sự kiện vào context   │
└─────────────────────────┬─────────────────────────────────┘
                          ▼
┌───────────────────────────────────────────────────────────┐
│ 4. HTTP POST https://api.anthropic.com/v1/messages         │
│    model: claude-sonnet-4-6                                │
│    system: <DatVe Assistant + context events>             │
│    messages: [history... + user message]                  │
└─────────────────────────┬─────────────────────────────────┘
                          ▼
┌───────────────────────────────────────────────────────────┐
│ 5. Phản hồi từ Claude → lưu DB → trả về JSON cho frontend │
│    {reply, events, suggestions, tokens_used}              │
└───────────────────────────────────────────────────────────┘"""
add_code_block(doc, chatbot_arch)

add_heading_2(doc, '5.2. Quy trình xử lý hội thoại')
add_bullets(doc, [
    ('Bước 1 - Nhận tin nhắn:', "Frontend gửi POST /chatbot/send kèm CSRF token và session_id."),
    ('Bước 2 - Validate & lưu lịch sử:', "Controller kiểm tra dữ liệu, lưu tin nhắn user vào bảng chat_messages."),
    ('Bước 3 - Phát hiện ý định:', "Service phân tích từ khóa (booking, event_search, pricing, cancellation...)."),
    ('Bước 4 - Truy xuất dữ liệu:', "Eloquent query lọc sự kiện phù hợp, đưa vào context (top 5 sự kiện)."),
    ('Bước 5 - Gọi Claude API:', "Gửi system prompt + lịch sử hội thoại (20 lượt gần nhất) đến Anthropic."),
    ('Bước 6 - Lưu phản hồi:', "Lưu reply của assistant cùng metadata (intent, model, tokens_used)."),
    ('Bước 7 - Trả về frontend:', "JSON gồm reply, events liên quan, suggestions để hiển thị nút gợi ý."),
    ('Bước 8 - Fallback:', "Nếu API lỗi, service trả về danh sách sự kiện thô để không gián đoạn UX."),
])

add_heading_2(doc, '5.3. Mã nguồn dịch vụ AI chính')

add_heading_3(doc, 'AiChatbotService::ask() - Hàm chính')
add_code_block(doc, '''public function ask(string $message, array $history = [], ?User $user = null): array
{
    $intent  = $this->detectIntent($message);
    $context = $this->buildContext($intent, $message);
    $systemPrompt = $this->buildSystemPrompt($user, $context);

    $response = Http::withHeaders([
        'x-api-key' => $this->apiKey,
        'anthropic-version' => '2023-06-01',
        'content-type' => 'application/json',
    ])->timeout(30)->post($this->apiUrl, [
        'model' => $this->model,           // claude-sonnet-4-6
        'max_tokens' => $this->maxTokens,  // 1024
        'system' => $systemPrompt,
        'messages' => $this->formatMessages($history, $message),
    ]);

    if (!$response->successful()) {
        return $this->fallback($message, $context);
    }

    $data   = $response->json();
    $reply  = $data['content'][0]['text'] ?? '';
    $tokens = ($data['usage']['input_tokens'] ?? 0)
            + ($data['usage']['output_tokens'] ?? 0);

    return [
        'content'     => $reply,
        'metadata'    => ['intent' => $intent, 'model' => $this->model],
        'tokens_used' => $tokens,
        'suggestions' => $this->generateSuggestions($intent),
        'events'      => $context['events'] ?? [],
    ];
}''')

add_heading_3(doc, 'System Prompt định danh trợ lý')
add_code_block(doc, '''Bạn là "DatVe Assistant" - trợ lý ảo của hệ thống đặt vé DatVe.vn.
Vai trò: hỗ trợ khách hàng tra cứu sự kiện, tư vấn vé, hướng dẫn đặt vé.

Quy tắc:
1. Trả lời bằng tiếng Việt, ngắn gọn, thân thiện, chuyên nghiệp.
2. Khi gợi ý sự kiện, dùng dữ liệu thật ở phần CONTEXT, KHÔNG bịa.
3. Định dạng giá tiền theo VNĐ. Hiển thị ngày theo định dạng dd/mm/yyyy HH:MM.
4. Khi người dùng muốn đặt vé, hướng dẫn nhấn "Đặt vé ngay" trên trang sự kiện.
5. Phương thức thanh toán: VNPay, MoMo, hoặc chuyển khoản.
6. Chính sách hủy vé: được hủy miễn phí trước sự kiện 24 giờ.
7. Nếu không có thông tin, hãy thừa nhận và đề nghị người dùng tìm kiếm.

CONTEXT - Sự kiện liên quan:
{ "events": [ ... JSON từ DB ... ] }''', language='text')

add_heading_3(doc, 'Phát hiện ý định (Intent Detection)')
add_code_block(doc, '''private function detectIntent(string $message): string
{
    $msg = mb_strtolower($message);
    return match (true) {
        str_contains($msg, 'đặt vé') || str_contains($msg, 'mua vé') => 'booking',
        str_contains($msg, 'sự kiện') || str_contains($msg, 'concert')
            || str_contains($msg, 'show') => 'event_search',
        str_contains($msg, 'giá') => 'pricing',
        str_contains($msg, 'hủy') || str_contains($msg, 'hoàn tiền') => 'cancellation',
        str_contains($msg, 'thanh toán') => 'payment',
        default => 'general',
    };
}''')

add_page_break(doc)

# ==================== CHƯƠNG 6 ====================
add_heading_1(doc, 'CHƯƠNG 6. TÍNH NĂNG & GIAO DIỆN')

add_heading_2(doc, '6.1. Trang chủ')
add_ui_mockup(doc, 'Mô phỏng giao diện Trang chủ',
    'Hiển thị banner hero, ô tìm kiếm, sự kiện nổi bật, danh mục và giới thiệu AI Chatbot.',
    [
        '# Sự kiện đỉnh cao, đặt vé chỉ trong giây lát',
        '> Hơn 5.000 sự kiện đang chờ bạn • AI Chatbot 24/7',
        '',
        '🔍 [Ô tìm kiếm: tên sự kiện / địa điểm / ngày]    [BTN] Tìm kiếm',
        '',
        '## Sự kiện nổi bật 🔥',
        '[CARD] Sơn Tùng M-TP - Sky Tour 2026 — SVĐ Mỹ Đình — Từ 800.000đ',
        '[CARD] Hà Anh Tuấn - Saigon Feel — Nhà hát Hòa Bình — Từ 600.000đ',
        '[CARD] V-League: Hà Nội FC vs HAGL — SVĐ Hàng Đẫy — Từ 100.000đ',
        '[CARD] Lễ hội âm nhạc Mùa Hè 2026 — Công viên Yên Sở — Từ 1.200.000đ',
        '',
        '## Khám phá theo danh mục',
        '🎵 Concert    🎭 Sân khấu    🏆 Thể thao    🎓 Workshop    ✨ Festival',
        '',
        '## 🤖 Trợ lý ảo DatVe - AI Powered',
        '> "Tôi muốn xem concert ở Hà Nội cuối tuần" — AI tự gợi ý ngay',
        '[BTN] Trò chuyện ngay',
    ])

add_heading_2(doc, '6.2. Trang chi tiết sự kiện')
add_ui_mockup(doc, 'Giao diện chi tiết sự kiện',
    'Hiển thị thông tin đầy đủ, bảng giá vé, sidebar đặt vé sticky và sự kiện liên quan.',
    [
        '🎫 CONCERT  •  Featured',
        '# Sơn Tùng M-TP - Sky Tour 2026',
        '📅 Thứ Bảy, 17/06/2026 • 20:00     📍 SVĐ Mỹ Đình, Hà Nội',
        '',
        '## Giới thiệu sự kiện',
        'Đêm nhạc của ngôi sao hàng đầu Việt Nam với dàn âm thanh ánh sáng đẳng cấp quốc tế...',
        '',
        '## Thông tin chi tiết',
        '• Nhà tổ chức: M-TP Entertainment',
        '• Tổng số vé: 25.000     • Còn lại: 12.430 vé',
        '',
        '## Bảng giá vé',
        '[CARD] VIP — 5.000.000đ — Vị trí đẹp nhất, kèm meet & greet',
        '[CARD] Standard — 2.900.000đ — Vị trí trung tâm tầm nhìn tốt',
        '[CARD] Economy — 800.000đ — Vị trí khán đài',
        '',
        '┌─ SIDEBAR ────────────────────┐',
        '│ Giá vé từ                    │',
        '│   800.000đ                   │',
        '│ [BTN] Đặt vé ngay            │',
        '│ [BTN] Hỏi AI tư vấn          │',
        '│ ✓ Vé chính hãng 100%         │',
        '│ ✓ E-ticket qua email         │',
        '│ ✓ Hủy miễn phí trước 24h     │',
        '└──────────────────────────────┘',
    ])

add_heading_2(doc, '6.3. Quy trình đặt vé & thanh toán')
add_paragraph(doc, "Quy trình 3 bước rõ ràng, có sidebar tóm tắt đơn hàng cập nhật theo thời gian thực:", indent=0.6)
add_ui_mockup(doc, 'Trang Checkout - Đặt vé',
    'Form đặt vé gồm chọn loại vé, thông tin liên hệ và phương thức thanh toán.',
    [
        '# Đặt vé: Sơn Tùng M-TP - Sky Tour 2026',
        '',
        '## ❶ Chọn loại vé',
        '• VIP            5.000.000đ   [−] [ 1 ] [+]',
        '• Standard       2.900.000đ   [−] [ 2 ] [+]',
        '• Economy          800.000đ   [−] [ 0 ] [+]',
        '',
        '## ❷ Thông tin liên hệ',
        'Họ tên: [_______________]    Email: [_______________]',
        'SĐT:    [_______________]    Ghi chú: [_____________]',
        '',
        '## ❸ Phương thức thanh toán',
        '◉ VNPay (ATM/Visa/QR)    ○ MoMo    ○ Thanh toán tại quầy',
        '',
        '┌─ TÓM TẮT ──────────────────┐',
        '│ Sơn Tùng M-TP Sky Tour 2026│',
        '│ 📅 17/06/2026 20:00         │',
        '│ ─────────────              │',
        '│ VIP x1         5.000.000đ  │',
        '│ Standard x2    5.800.000đ  │',
        '│ ─────────────              │',
        '│ Tổng: 10.800.000đ          │',
        '│ [BTN] Xác nhận đặt vé      │',
        '└────────────────────────────┘',
    ])

add_heading_3(doc, 'Mã nguồn xử lý đặt vé an toàn (race-condition-free)')
add_code_block(doc, '''public function createBooking(User $user, array $data): Booking
{
    return DB::transaction(function () use ($user, $data) {
        $total = 0;
        $itemsData = [];

        foreach ($data['tickets'] as $row) {
            // Khóa hàng vé - ngăn 2 user cùng giành 1 vé
            $ticket = Ticket::lockForUpdate()->findOrFail($row['ticket_id']);
            if (!$ticket->isAvailable($row['quantity'])) {
                throw new \\RuntimeException("Loại vé '{$ticket->name}' không đủ.");
            }
            $total += $ticket->price * $row['quantity'];
            $itemsData[] = compact('ticket') + $row + ['unit_price' => $ticket->price];
        }

        $booking = Booking::create([
            'user_id' => $user->id, 'event_id' => $data['event_id'],
            'total_amount' => $total, 'status' => 'pending',
            'payment_method' => $data['payment_method'],
            'customer_name'  => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'customer_phone' => $data['customer_phone'],
        ]);

        foreach ($itemsData as $item) {
            BookingItem::create([
                'booking_id' => $booking->id,
                'ticket_id'  => $item['ticket']->id,
                'quantity'   => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal'   => $item['unit_price'] * $item['quantity'],
            ]);
            $item['ticket']->increment('sold', $item['quantity']);
            $booking->event->decrement('available_seats', $item['quantity']);
        }
        return $booking;
    });
}''')

add_heading_2(doc, '6.4. Trang quản trị (Admin Dashboard)')
add_ui_mockup(doc, 'Dashboard quản trị',
    'Hiển thị thống kê tổng quan, đặt vé gần đây, sự kiện bán chạy.',
    [
        '# 📊 Dashboard quản trị',
        '',
        '┌─ Tổng sự kiện ─┐ ┌─ Người dùng ─┐ ┌─ Đặt vé ─┐ ┌─ Doanh thu ─┐',
        '│      48        │ │     2.451    │ │   1.892  │ │ 2.4 tỷ VNĐ  │',
        '└────────────────┘ └──────────────┘ └──────────┘ └─────────────┘',
        '',
        '## Đặt vé gần đây',
        '• DV261218ABC  Nguyễn Văn A   Sơn Tùng Sky Tour    5.800.000đ  ● Đã thanh toán',
        '• DV261218DEF  Trần Thị B     Hà Anh Tuấn         1.800.000đ  ● Chờ thanh toán',
        '• DV261218GHI  Lê Văn C       V-League Hà Nội FC    500.000đ  ● Đã thanh toán',
        '',
        '## Top sự kiện bán chạy',
        '1. Sơn Tùng M-TP - Sky Tour 2026  ████████████████████  4.512',
        '2. Hà Anh Tuấn - Saigon Feel      ████████████          2.118',
        '3. V-League: Hà Nội vs HAGL       █████████             1.987',
    ])

add_page_break(doc)

# ==================== CHƯƠNG 7 ====================
add_heading_1(doc, 'CHƯƠNG 7. BẢO MẬT & HIỆU NĂNG')

add_heading_2(doc, '7.1. Các biện pháp bảo mật')
add_bullets(doc, [
    ('CSRF Protection:', "Tự động bảo vệ mọi form POST qua middleware VerifyCsrfToken của Laravel."),
    ('SQL Injection:', "Eloquent ORM và Query Builder dùng prepared statements, không nối chuỗi SQL."),
    ('XSS Protection:', "Blade tự động escape biến với cú pháp {{ $variable }}."),
    ('Mass Assignment:', "Sử dụng $fillable trong Model để chỉ cho phép gán các cột an toàn."),
    ('Password Hashing:', "Mật khẩu hash bằng bcrypt thông qua Hash::make() và auto-hash cast."),
    ('API Authentication:', "Laravel Sanctum cho mobile app với token bearer."),
    ('Rate Limiting:', "throttle:30,1 trên endpoint chatbot tránh abuse API Claude."),
    ('Payment Signature:', "HMAC-SHA512 xác thực callback từ VNPay tránh giả mạo."),
    ('Lock for Update:', "DB::transaction + lockForUpdate() tránh race condition khi đặt vé."),
    ('Environment Secrets:', "API key và mật khẩu DB lưu trong file .env, không commit lên Git."),
])

add_heading_2(doc, '7.2. Tối ưu hiệu năng')
add_bullets(doc, [
    ('Eager Loading:', "Sử dụng with('tickets') để tránh truy vấn N+1."),
    ('Database Indexes:', "Index các cột tìm kiếm/lọc: slug, category, start_date, status, session_id."),
    ('Pagination:', "Dùng paginate() thay vì get() cho danh sách dài (12-20 bản ghi/trang)."),
    ('Cache (production):', "Redis cache cho danh sách sự kiện nổi bật, kết quả tìm kiếm phổ biến."),
    ('Queue Email:', "Gửi email xác nhận qua queue background, không chặn response."),
    ('CDN:', "Phục vụ CSS/JS/ảnh qua CDN, lazy-load hình ảnh sự kiện."),
    ('Token Optimization:', "Giới hạn 20 tin nhắn gần nhất gửi vào Claude API tránh dùng nhiều token."),
])

add_page_break(doc)

# ==================== CHƯƠNG 8 ====================
add_heading_1(doc, 'CHƯƠNG 8. HƯỚNG DẪN CÀI ĐẶT & TRIỂN KHAI')

add_heading_2(doc, '8.1. Yêu cầu hệ thống')
add_bullets(doc, [
    "PHP 8.2 trở lên kèm các extension: BCMath, Ctype, Curl, DOM, Fileinfo, JSON, Mbstring, OpenSSL, PCRE, PDO, Tokenizer, XML.",
    "Composer 2.6+",
    "MySQL 8.0+ hoặc MariaDB 10.6+",
    "Node.js 18+ (nếu build assets với Vite)",
    "API Key của Anthropic Claude (đăng ký tại https://console.anthropic.com)",
])

add_heading_2(doc, '8.2. Các bước cài đặt')
add_code_block(doc, '''# 1. Clone source code
git clone https://github.com/your-org/datve.git
cd datve

# 2. Cài đặt dependencies
composer install

# 3. Cấu hình môi trường
cp .env.example .env
php artisan key:generate

# 4. Cập nhật .env (DB + API keys)
DB_DATABASE=datve_db
DB_USERNAME=root
DB_PASSWORD=secret
ANTHROPIC_API_KEY=sk-ant-xxxxxxxxxx
ANTHROPIC_MODEL=claude-sonnet-4-6

# 5. Tạo CSDL và chạy migration + seeder
php artisan migrate --seed

# 6. Tạo symbolic link cho storage
php artisan storage:link

# 7. Khởi động server phát triển
php artisan serve''', language='bash')

add_heading_2(doc, '8.3. Triển khai production')
add_bullets(doc, [
    "Sử dụng Nginx hoặc Apache làm web server, trỏ document root vào thư mục public/.",
    "Bật HTTPS với chứng chỉ Let's Encrypt.",
    "Optimize Laravel: php artisan config:cache && php artisan route:cache && php artisan view:cache.",
    "Sử dụng Supervisor để chạy queue worker: php artisan queue:work.",
    "Schedule cron 1 phút: * * * * * cd /var/www/datve && php artisan schedule:run.",
    "Sao lưu DB hàng ngày bằng mysqldump hoặc Laravel Backup package.",
    "Theo dõi log lỗi qua Laravel Telescope (dev) hoặc Sentry (production).",
])

add_heading_2(doc, '8.4. Tài khoản đăng nhập mẫu')
add_table(doc,
    ['Vai trò', 'Email', 'Mật khẩu'],
    [
        ['Quản trị viên', 'admin@datve.vn', 'admin123'],
        ['Khách hàng', 'user@datve.vn', 'user12345'],
    ])

add_page_break(doc)

# ==================== CHƯƠNG 9 ====================
add_heading_1(doc, 'CHƯƠNG 9. KẾT LUẬN & HƯỚNG PHÁT TRIỂN')

add_heading_2(doc, '9.1. Kết quả đạt được')
add_paragraph(doc,
    "Dự án DatVe.vn đã hoàn thành chuyển đổi từ mã nguồn PHP thuần sang mô hình MVC chuẩn trên Laravel 11. "
    "Toàn bộ chức năng cốt lõi của hệ thống đặt vé trực tuyến đã được triển khai, bao gồm quản lý sự kiện, "
    "đặt vé, thanh toán đa kênh, và một AI Chatbot thông minh tích hợp Claude API hỗ trợ khách hàng 24/7 "
    "bằng tiếng Việt tự nhiên.",
    indent=0.6)

add_bullets(doc, [
    ('✓ Mô hình MVC chuẩn:', "7 models, 8 controllers, 3 services, 15+ Blade views được tổ chức rõ ràng."),
    ('✓ Cơ sở dữ liệu:', "8 bảng với quan hệ chặt chẽ, hỗ trợ giao dịch nguyên tử."),
    ('✓ AI Chatbot:', "Tích hợp Claude AI với cơ chế RAG, intent detection, fallback an toàn."),
    ('✓ Giao diện:', "Modern, responsive, dùng Be Vietnam Pro font và gradient màu chuyên nghiệp."),
    ('✓ Bảo mật:', "Đầy đủ các lớp phòng vệ chuẩn OWASP Top 10."),
    ('✓ Mở rộng:', "API RESTful sẵn sàng cho mobile app, cấu trúc cho phép tích hợp thêm cổng thanh toán."),
])

add_heading_2(doc, '9.2. Hạn chế hiện tại')
add_bullets(doc, [
    "Chưa tích hợp sơ đồ chọn ghế trực quan (seat-picker) cho rạp hát/sân vận động.",
    "Chưa hỗ trợ in vé giấy mã QR động cho đối tác bán vé offline.",
    "AI chatbot chưa dùng tool-use (function calling) để tự động đặt vé thay người dùng.",
    "Chưa có hệ thống khuyến mãi/mã giảm giá nâng cao.",
])

add_heading_2(doc, '9.3. Hướng phát triển trong tương lai')
add_bullets(doc, [
    ('Sơ đồ chỗ ngồi (Seat Map):', "Tích hợp thư viện vẽ ghế ngồi tương tác cho rạp hát."),
    ('AI Tool Use:', "Cho phép Claude tự động gọi API đặt vé sau khi xác nhận thông tin với khách."),
    ('Mobile App:', "Phát triển ứng dụng React Native dùng chung backend Laravel."),
    ('Phân tích dữ liệu:', "Dashboard BI với biểu đồ doanh thu, dự báo bằng ML."),
    ('Đa ngôn ngữ:', "Hỗ trợ tiếng Anh cho khách du lịch quốc tế."),
    ('Chương trình loyalty:', "Tích điểm, hạng thành viên, ưu đãi sinh nhật."),
    ('Mã QR Check-in:', "App quét QR tại cổng sự kiện để check-in nhanh."),
    ('Streaming sự kiện:', "Tích hợp livestream cho người mua vé online."),
])

add_heading_2(doc, '9.4. Lời kết')
add_paragraph(doc,
    "Dự án DatVe.vn không chỉ là một ứng dụng đặt vé thông thường mà còn là minh chứng cho việc kết hợp "
    "các best-practice của Laravel framework với sức mạnh của AI hiện đại. Kiến trúc MVC kết hợp Service Layer "
    "giúp code dễ bảo trì và mở rộng, trong khi tích hợp Claude AI mang đến trải nghiệm khách hàng vượt trội "
    "thông qua giao tiếp ngôn ngữ tự nhiên. Hệ thống đã sẵn sàng cho việc triển khai production và phát triển "
    "thêm các tính năng nâng cao.",
    indent=0.6)

add_paragraph(doc, "", space_after=12)
add_paragraph(doc, "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━",
              align=WD_ALIGN_PARAGRAPH.CENTER, color=PRIMARY)
add_paragraph(doc, "Xin chân thành cảm ơn quý thầy cô đã đọc báo cáo này.",
              align=WD_ALIGN_PARAGRAPH.CENTER, italic=True, color=GRAY)
add_paragraph(doc, f"DatVe.vn — Laravel 11 × Claude AI — {datetime.now().year}",
              align=WD_ALIGN_PARAGRAPH.CENTER, bold=True, color=PRIMARY, size=12)

# ==================== LƯU FILE ====================
doc.save(OUT_PATH)
print(f"✓ Báo cáo đã tạo: {OUT_PATH}")
print(f"  Số đoạn: {len(doc.paragraphs)}")
