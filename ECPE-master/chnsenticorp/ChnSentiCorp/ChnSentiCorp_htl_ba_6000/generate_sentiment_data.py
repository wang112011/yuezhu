import os
import codecs

folder=["./neg","./pos"]
record=dict()

for fold in folder:
    record[fold]=0
    out_file = fold + "_6000.txt"
    out = codecs.open(out_file,"w",errors="ignore",encoding="gbk")
    for _,_,filenames in os.walk(fold):
        for filename in filenames:
            file=codecs.open(os.path.join(fold, filename).replace("\\",'/'), "r",errors="ignore",encoding="gbk")
            context = file.read()
            file.close()
            context=context.replace('\n', '').replace('\r', '')+"\n"
            out.writelines(context)
            record[fold]+=1
    out.close()

print("record:",record)
