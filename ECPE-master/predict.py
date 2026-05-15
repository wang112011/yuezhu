import tensorflow as tf
import pickle
import numpy as np
import jieba
from pair import FLAGS  # 新增这行导入FLAGS


class EmotionCausePredictor:
    def __init__(self, model_dir="unified_model"):
        self.graph = tf.Graph()
        with self.graph.as_default():
            self.sess = tf.Session()
            tf.saved_model.loader.load(
                self.sess,
                [tf.saved_model.tag_constants.SERVING],
                model_dir
            )
            # 获取输入输出张量
            self.x = self.graph.get_tensor_by_name("input_text_pair:0")
            self.len = self.graph.get_tensor_by_name("input_length:0")
            self.dist = self.graph.get_tensor_by_name("input_distance:0")
            self.emotion = self.graph.get_tensor_by_name("EmotionCauseSystem/Emotion/emotion_output:0")
            self.cause = self.graph.get_tensor_by_name("EmotionCauseSystem/Cause/cause_output:0")
            self.relation = self.graph.get_tensor_by_name("EmotionCauseSystem/Relation/relation_output:0")

        # 加载词表
        with open(f"{model_dir}/word_mapping.pkl", "rb") as f:
            self.word_id_mapping = pickle.load(f)

    def predict(self, text1, text2):

        # 分词和编码
        words1 = [self.word_id_mapping.get(w, 0) for w in jieba.cut(text1)]
        words2 = [self.word_id_mapping.get(w, 0) for w in jieba.cut(text2)]

        # 填充到固定长度（使用FLAGS.max_sen_len）
        words1 = words1[:FLAGS.max_sen_len] + [0] * (FLAGS.max_sen_len - len(words1))
        words2 = words2[:FLAGS.max_sen_len] + [0] * (FLAGS.max_sen_len - len(words2))

        # 构造输入
        feed_dict = {
            self.x: [[words1, words2]],
            self.len: [[len(words1), len(words2)]],
            self.dist: [abs(len(words1) - len(words2))]
        }

        # 运行预测
        e, c, r = self.sess.run([self.emotion, self.cause, self.relation], feed_dict)

        return {
            "text_pair": [text1, text2],
            "emotion": {
                # "type": "负面情绪" if np.argmax(e[0]) == 0 else "正面情绪",
                "type":   np.argmax(e[0])  ,
                "description": f"The model believes that this sentence{'negative' if np.argmax(e[0]) == 0 else 'front'}emotion(Confidence level:{np.max(e[0]):.1%})",
              #  "description": f"模型认为这句话表达{'负面' if np.argmax(e[0]) == 0 else '正面'}情绪（置信度：{np.max(e[0]):.1%}）",
                "confidence": float(np.max(e[0]))
            },
            "cause": {
                "is_cause":  np.argmax(c[0]) ,
                "description": f"The model believes that this sentence{'Yes' if np.argmax(c[0]) else 'No'}cause(Confidence level:{np.max(c[0]):.1%})",
                #"description": f"模型认为这句话{'是' if np.argmax(c[0]) else '不是'}原因表述（置信度：{np.max(c[0]):.1%}）",
                "confidence": float(np.max(c[0]))
            },
            "relation": {
                "is_related":  np.argmax(r[0]),
                "description": f"The model believes that this sentence{'Exist' if np.argmax(r[0]) else 'Not Exist'}elation(Confidence level:{np.max(r[0]):.1%})",
                #"description": f"模型认为这两句话{'存在' if np.argmax(r[0]) else '不存在'}因果关系（置信度：{np.max(r[0]):.1%}）",
                "confidence": float(np.max(r[0]))
            }
        }

import sys
if __name__ == "__main__":
    #print('ok')
    #exit
    # 初始化预测器
    predictor = EmotionCausePredictor()
    arg1 = sys.argv[1]
    arg2 = ""

    result = predictor.predict(
        arg1,
        arg2
    )


    # 打印结果
    #print (arg1)
    # print("情绪分析结果:", result["emotion"])
    # print("原因分析结果:", result["cause"])
    # print("关系判断结果:", result["relation"])
    print(  result["emotion"])
    print(  result["cause"])
    print( result["relation"])
  