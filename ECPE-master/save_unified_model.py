import tensorflow as tf
import pickle
import numpy as np
from pair import FLAGS, build_model, load_w2v


def save_unified_model():
    tf.reset_default_graph()

    # 1. 定义输入占位符（与原始模型一致）
    x = tf.placeholder(tf.int32, [None, 2, FLAGS.max_sen_len], name="input_text_pair")
    sen_len = tf.placeholder(tf.int32, [None, 2], name="input_length")
    distance = tf.placeholder(tf.int32, [None], name="input_distance")

    # 2. 加载并转换词向量
    _, word_id_mapping, word_embedding, pos_embedding = load_w2v(
        FLAGS.embedding_dim, FLAGS.embedding_dim_pos,
        'data_combine/clause_keywords.csv', FLAGS.w2v_file
    )
    word_embedding = tf.constant(word_embedding.astype(np.float32), name="word_embedding")
    pos_embedding = tf.constant(pos_embedding.astype(np.float32), name="pos_embedding")

    # 3. 构建模型计算图
    with tf.variable_scope("EmotionCauseSystem"):
        # 情绪识别分支
        with tf.variable_scope("Emotion"):
            pred_emotion, _ = build_model(
                word_embedding, pos_embedding,
                x, sen_len, 1.0, 1.0, distance, None
            )
            tf.identity(pred_emotion, name="emotion_output")

        # 原因识别分支
        with tf.variable_scope("Cause"):
            pred_cause, _ = build_model(
                word_embedding, pos_embedding,
                x, sen_len, 1.0, 1.0, distance, None
            )
            tf.identity(pred_cause, name="cause_output")

        # 关系判断主分支
        with tf.variable_scope("Relation"):
            pred_relation, _ = build_model(
                word_embedding, pos_embedding,
                x, sen_len, 1.0, 1.0, distance, None
            )
            tf.identity(pred_relation, name="relation_output")

    # 4. 创建模拟输入数据用于保存模型
    dummy_input = np.zeros((1, 2, FLAGS.max_sen_len), dtype=np.int32)
    dummy_len = np.array([[10, 10]], dtype=np.int32)
    dummy_dist = np.array([0], dtype=np.int32)

    # 5. 保存模型
    with tf.Session() as sess:
        sess.run(tf.global_variables_initializer())

        # 运行一次前向传播确保计算图完整
        sess.run([
            tf.get_default_graph().get_tensor_by_name("EmotionCauseSystem/Emotion/emotion_output:0"),
            tf.get_default_graph().get_tensor_by_name("EmotionCauseSystem/Cause/cause_output:0"),
            tf.get_default_graph().get_tensor_by_name("EmotionCauseSystem/Relation/relation_output:0")
        ], feed_dict={
            x: dummy_input,
            sen_len: dummy_len,
            distance: dummy_dist
        })

        # 保存为SavedModel
        builder = tf.saved_model.builder.SavedModelBuilder("unified_model")
        builder.add_meta_graph_and_variables(
            sess,
            [tf.saved_model.tag_constants.SERVING],
            signature_def_map={
                "predict": tf.saved_model.signature_def_utils.predict_signature_def(
                    inputs={
                        "text_pair": x,
                        "length": sen_len,
                        "distance": distance
                    },
                    outputs={
                        "emotion": pred_emotion,
                        "cause": pred_cause,
                        "relation": pred_relation
                    }
                )
            }
        )
        builder.save()

        # 保存词表
        with open("unified_model/word_mapping.pkl", "wb") as f:
            pickle.dump(word_id_mapping, f)

    print("✅ 统一模型已成功保存到: unified_model/")


if __name__ == "__main__":
    save_unified_model()