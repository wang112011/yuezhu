import pdfkit
import sys
import time
config = pdfkit.configuration(wkhtmltopdf='C:\\Program Files\\wkhtmltopdf\\bin\\wkhtmltopdf.exe')
review_id='4'
filename='D:\\xampp\\htdocs\\yuezhu\\images\\report.pdf'
review_id=sys.argv[1]
filename=sys.argv[2]
# 定义一个函数，使用 pdfkit 来生成 PDF
def save_pdf_with_delay(url, output_path, delay_seconds):
    # 暂停指定的秒数，以确保页面加载完成
    #time.sleep(delay_seconds)
    options = {
        'javascript-delay': delay_seconds * 1000  # 将秒数转换为毫秒
    }
    # 使用 pdfkit 从 URL 生成 PDF
    pdfkit.from_url(url, output_path, options=options, configuration=config)
save_pdf_with_delay('http://localhost:8080/yuezhu/report1.html?type=2&id='+review_id, filename, 1)
print('OK')