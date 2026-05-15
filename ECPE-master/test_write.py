import os

# 测试路径
save_dir = r'E:\ECPE-master\pair_data\Ind_BiLSTM_1'
os.makedirs(save_dir, exist_ok=True)

# 测试写入
debug_file = os.path.join(save_dir, 'debug_test.txt')
try:
    with open(debug_file, 'w') as f:
        f.write("TEST")
    print(f"文件已生成: {debug_file}")
except Exception as e:
    print(f"错误: {e}")