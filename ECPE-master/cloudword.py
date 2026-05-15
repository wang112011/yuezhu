import jieba
from collections import Counter
from wordcloud import WordCloud
import matplotlib.pyplot as plt
from PIL import Image, ImageFont
import numpy as np
import random
import os


def generate_word_cloud(text, output_file='wordcloud.png',
                        top_n=60,  # 只显示前N个高频词
                        mask_image=None,
                        font_path='C:/Windows/Fonts/simhei.ttf'):
    """
    生成只包含高频词汇的词云图
    :param text: 输入文本
    :param output_file: 输出图片文件名
    :param top_n: 只显示前N个高频词
    :param mask_image: 词云形状蒙版图片路径
    :param font_path: 字体文件路径
    :return: 词频统计结果
    """
    # 中文分词
    words = jieba.lcut(text)

    # 过滤单字和标点
    filtered_words = [w for w in words if len(w) > 1 and not w.isspace()]

    # 统计词频并获取前N个高频词
    word_counts = Counter(filtered_words)
    top_words = word_counts.most_common(top_n)
    top_dict = dict(top_words)  # 转换为字典格式

    # 设置词云参数
    wc = WordCloud(
        font_path=font_path,
        width=800,
        height=600,
        background_color='white',
        max_words=top_n,  # 限制显示词数
        max_font_size=150,
        min_font_size=20,  # 调大最小字体避免小字
        random_state=42,
        collocations=False  # 不显示词组搭配
    )

    # 只生成高频词的词云
    wc.generate_from_frequencies(top_dict)

    # 显示词云
    plt.figure(figsize=(12, 8))
    plt.imshow(wc, interpolation='bilinear')
    plt.axis('off')
    print(output_file)
    plt.savefig(output_file, dpi=300, bbox_inches='tight')
    # plt.show()

    return top_words

import pymysql
import sys
conn = pymysql.connect(
    host='localhost',      # 数据库地址（本地默认localhost）
    user='root',           # 你的用户名
    password='',     # 你的密码
    database='hotel_booking',    # 数据库名称（需提前创建）
    charset='utf8mb4'      # 编码格式
)

# 创建游标对象（用于执行SQL）
cursor = conn.cursor()
 


review_id = sys.argv[1]
filename = sys.argv[2]
# filename='E:\\xampp\\htdocs\\yuezhu\\images\\high_freq_wordcloud.png'
# review_id='4' 
#从数据库抓取的，随时改，及时生效
cursor.execute("SELECT replace(trim(review_text),' ','') as A1 FROM reviews where   hotel_id="+review_id)  # 执行SQL查询
results = cursor.fetchall()  # 获取全部结果
test_text = ""
for row in results:
    test_text+=row[0]
cursor.close()
conn.close()
#print(test_text)

# 生成词云（只显示前20个高频词）
top_words = generate_word_cloud(test_text, filename, top_n=60)
print(filename)
#E:\MyProject\cf\model\ECPE-master\ECPE-master\Tensorflow.exe 4  cloudword.py E:/MyProject/py38/python.exe  D:\xampp\htdocs\yuezhu\images\wordcloud.png
# for i, (word, count) in enumerate(top_words, 1):
#     print(f"{i}. {word}: {count}次")