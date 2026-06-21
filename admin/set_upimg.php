<?php
/**
 * LOGO设置
**/
include("../includes/common.php");
$title='LOGO设置';

if(isset($_POST['s']) && $_POST['s']=='1'){
    header('Content-Type: text/html; charset=UTF-8');
    if($islogin!=1){
        echo "<script>parent.showUploadResult(false, '请先登录');</script>";
        exit;
    }
    if(!checkRefererHost()){
        echo "<script>parent.showUploadResult(false, '来源验证失败');</script>";
        exit;
    }
    if(!isset($_FILES['file']) || $_FILES['file']['error']!==0){
        echo "<script>parent.showUploadResult(false, '未选择文件或文件上传错误');</script>";
        exit;
    }
    $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
    $allowedExts = ['png', 'jpg', 'jpeg', 'gif', 'webp'];
    if(!in_array($ext, $allowedExts)){
        echo "<script>parent.showUploadResult(false, '只支持上传 png, jpg, jpeg, gif, webp 格式的图片');</script>";
    }elseif($_FILES['file']['size'] > 2*1024*1024){
        echo "<script>parent.showUploadResult(false, '文件大小不能超过2MB');</script>";
    }else{
        $imageInfo = @getimagesize($_FILES['file']['tmp_name']);
        if($imageInfo === false){
            echo "<script>parent.showUploadResult(false, '无效的图片文件');</script>";
        }else{
            $imageType = $imageInfo[2];
            $allowedTypes = [IMAGETYPE_PNG, IMAGETYPE_JPEG, IMAGETYPE_GIF, IMAGETYPE_WEBP];
            if(!in_array($imageType, $allowedTypes)){
                echo "<script>parent.showUploadResult(false, '不支持的图片格式');</script>";
            }else{
                $new_name = 'logo_'.bin2hex(random_bytes(16)).'.'.$ext;
                $upload_dir = ROOT.'assets/img/upload/';
                if(!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
                $filepath = $upload_dir.$new_name;
                if(move_uploaded_file($_FILES['file']['tmp_name'], $filepath)){
                    chmod($filepath, 0644);
                    saveSetting('custom_logo', 'assets/img/upload/'.$new_name);
                    $CACHE->clear();
                    $logo_path = 'assets/img/upload/'.$new_name;
                    echo "<script>parent.showUploadResult(true, '上传成功！', '../".$logo_path."');</script>";
                }else{
                    echo "<script>parent.showUploadResult(false, '上传失败，可能没有文件写入权限');</script>";
                }
            }
        }
    }
    exit;
}

include './head.php';
if($islogin==1){}else exit("<script language='javascript'>window.location.href='./login.php';</script>");

$conf=$CACHE->pre_fetch();
$logo_path = isset($conf['custom_logo']) ? $conf['custom_logo'] : '';
$display_logo = $logo_path ? '../'.$logo_path : '../assets/img/logo.png';
?>
<style>
.settings-container {padding: 24px; max-width: 1000px; margin: 0 auto;}
.panel-primary {border-top: 3px solid var(--ant-primary-color);}

.logo-upload-container {display: flex; gap: 32px; flex-wrap: wrap;}
.upload-area {flex: 1; min-width: 300px;}
.preview-area {flex: 1; min-width: 300px;}

.upload-box {
    border: 2px dashed #dcdfe6;
    border-radius: 8px;
    padding: 40px 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s;
    background: #fafafa;
}
.upload-box:hover {
    border-color: #409eff;
    background: #f0f7ff;
}
.upload-box.dragover {
    border-color: #409eff;
    background: #e6f1fc;
}
.upload-icon {
    font-size: 48px;
    color: #c0c4cc;
    margin-bottom: 16px;
}
.upload-text {
    color: #606266;
    font-size: 14px;
    margin-bottom: 8px;
}
.upload-hint {
    color: #909399;
    font-size: 12px;
}
.upload-hint em {color: #409eff; font-style: normal;}

.preview-card {
    background: #fff;
    border: 1px solid #ebeef5;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 12px 0 rgba(0,0,0,0.05);
}
.preview-header {
    padding: 16px 20px;
    border-bottom: 1px solid #ebeef5;
    background: #fafafa;
    font-weight: 500;
    color: #303133;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.preview-header .status {
    font-size: 12px;
    padding: 4px 10px;
    border-radius: 4px;
    background: #f0f9eb;
    color: #67c23a;
}
.preview-body {
    padding: 24px;
    text-align: center;
    background: #f5f7fa;
    min-height: 150px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.preview-body img {
    max-width: 100%;
    max-height: 120px;
    background: #fff;
    padding: 10px;
    border: 1px solid #ebeef5;
    border-radius: 4px;
}
.preview-footer {
    padding: 16px 20px;
    border-top: 1px solid #ebeef5;
    display: flex;
    gap: 12px;
    justify-content: center;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 20px;
    font-size: 14px;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.3s;
    border: 1px solid transparent;
    font-weight: 500;
}
.btn-primary {
    background: #409eff;
    border-color: #409eff;
    color: #fff;
}
.btn-primary:hover {
    background: #66b1ff;
    border-color: #66b1ff;
}
.btn-default {
    background: #fff;
    border-color: #dcdfe6;
    color: #606266;
}
.btn-default:hover {
    color: #409eff;
    border-color: #c6e2ff;
    background-color: #ecf5ff;
}
.btn-danger {
    background: #fff;
    border-color: #f56c6c;
    color: #f56c6c;
}
.btn-danger:hover {
    background: #fef0f0;
}

.upload-progress {
    display: none;
    margin-top: 16px;
}
.progress-bar {
    height: 6px;
    background: #ebeef5;
    border-radius: 3px;
    overflow: hidden;
}
.progress-inner {
    height: 100%;
    background: #409eff;
    border-radius: 3px;
    transition: width 0.3s;
}
.progress-text {
    font-size: 12px;
    color: #909399;
    margin-top: 8px;
    text-align: center;
}

.file-input {display: none;}
</style>
<div class="settings-container">
<div class="panel panel-primary">
<div class="panel-heading"><h3 class="panel-title">首页LOGO设置</h3></div>
<div class="panel-body">
  <div class="logo-upload-container">
    <div class="upload-area">
      <div class="upload-box" id="uploadBox" onclick="document.getElementById('fileInput').click()">
        <div class="upload-icon">
          <svg viewBox="0 0 1024 1024" width="48" height="48" fill="currentColor">
            <path d="M480 240v432a32 32 0 0 0 64 0V240a32 32 0 0 0-64 0z"/>
            <path d="M512 64C264.6 64 64 264.6 64 512s200.6 448 448 448 448-200.6 448-448S759.4 64 512 64zm0 820c-205.4 0-372-166.6-372-372s166.6-372 372-372 372 166.6 372 372-166.6 372-372 372z"/>
            <path d="M512 192m-48 0a48 48 0 1 0 96 0 48 48 0 1 0-96 0Z" transform="rotate(90 512 192)"/>
          </svg>
        </div>
        <div class="upload-text">点击或拖拽图片到此区域上传</div>
        <div class="upload-hint">支持 <em>png, jpg, jpeg, gif, webp</em> 格式，最大 <em>2MB</em></div>
      </div>
      <div class="upload-progress" id="uploadProgress">
        <div class="progress-bar">
          <div class="progress-inner" id="progressInner" style="width: 0%"></div>
        </div>
        <div class="progress-text" id="progressText">上传中...</div>
      </div>
      <form id="uploadForm" action="set_upimg.php" method="POST" enctype="multipart/form-data" target="uploadFrame">
        <input type="file" name="file" id="fileInput" class="file-input" accept="image/*" onchange="handleFileSelect(this)"/>
        <input type="hidden" name="s" value="1" />
      </form>
      <iframe name="uploadFrame" id="uploadFrame" style="display:none;"></iframe>
    </div>
    
    <div class="preview-area">
      <div class="preview-card">
        <div class="preview-header">
          <span>当前LOGO预览</span>
          <span class="status" id="logoStatus"><?php echo $logo_path ? '自定义' : '默认'; ?></span>
        </div>
        <div class="preview-body">
          <img id="logoPreview" src="<?php echo $display_logo; ?>?r=<?php echo rand(10000,99999); ?>" alt="LOGO"/>
        </div>
        <div class="preview-footer">
          <?php if($logo_path){ ?>
          <button class="btn btn-danger" onclick="resetLogo()">
            <svg viewBox="0 0 1024 1024" width="14" height="14" fill="currentColor" style="margin-right:6px;">
              <path d="M360 184h-8c4.4 0 8-3.6 8-8v8h304v-8c0 4.4 3.6 8 8 8h-8v72h72v-80c0-35.3-28.7-64-64-64H352c-35.3 0-64 28.7-64 64v80h72v-72zm504 72H160c-17.7 0-32 14.3-32 32v32c0 4.4 3.6 8 8 8h60.4l24.7 523c1.6 34.1 29.8 61 63.9 61h466c34.2 0 62.3-26.8 63.9-61l24.7-523H888c4.4 0 8-3.6 8-8v-32c0-17.7-14.3-32-32-32zM731.3 840H292.7l-24.2-512h487l-24.2 512z"/>
            </svg>
            恢复默认LOGO
          </button>
          <?php } ?>
          <button class="btn btn-default" onclick="refreshPreview()">
            <svg viewBox="0 0 1024 1024" width="14" height="14" fill="currentColor" style="margin-right:6px;">
              <path d="M909.1 209.3l-56.4 44.1C795.3 155.5 665.6 88 520 88 285 88 93.4 279.5 93.4 514.5S285 941 520 941c179.5 0 333.7-111.4 397.5-271.1 5.7-14.8-1.5-31.5-16.2-37.2-14.8-5.7-31.5 1.5-37.2 16.2-53.4 134-183.9 223.6-329.6 223.6-195.5 0-355.4-159.9-355.4-355.4S324.5 159.1 520 159.1c127.4 0 240.3 66.6 304.3 167.6l-67.6 52.8c-5.1 4-2.4 12.2 4.1 12.2h178.9c3.4 0 6.2-2.8 6.2-6.2V206.5c0-6.5-8.2-9.2-12.2-4.1z"/>
            </svg>
            刷新预览
          </button>
        </div>
      </div>
    </div>
  </div>
</div>
</div>
</div>
<script src="../assets/vendor/layer/3.1.1/layer.js"></script>
<script>
var uploadBox = document.getElementById('uploadBox');

uploadBox.addEventListener('dragover', function(e){
    e.preventDefault();
    this.classList.add('dragover');
});

uploadBox.addEventListener('dragleave', function(e){
    e.preventDefault();
    this.classList.remove('dragover');
});

uploadBox.addEventListener('drop', function(e){
    e.preventDefault();
    this.classList.remove('dragover');
    var files = e.dataTransfer.files;
    if(files.length > 0){
        document.getElementById('fileInput').files = files;
        handleFileSelect(document.getElementById('fileInput'));
    }
});

function handleFileSelect(input){
    if(input.files && input.files[0]){
        var file = input.files[0];
        var allowedTypes = ['image/png', 'image/jpeg', 'image/gif', 'image/webp'];
        if(!allowedTypes.includes(file.type)){
            showErrorAlert('只支持上传 png, jpg, jpeg, gif, webp 格式的图片');
            return;
        }
        if(file.size > 2*1024*1024){
            showErrorAlert('文件大小不能超过2MB');
            return;
        }
        
        var progressDiv = document.getElementById('uploadProgress');
        var progressInner = document.getElementById('progressInner');
        var progressText = document.getElementById('progressText');
        
        progressDiv.style.display = 'block';
        progressInner.style.width = '0%';
        progressText.textContent = '上传中...';
        
        var formData = new FormData(document.getElementById('uploadForm'));
        var xhr = new XMLHttpRequest();
        
        xhr.upload.onprogress = function(e){
            if(e.lengthComputable){
                var percent = Math.round((e.loaded / e.total) * 100);
                progressInner.style.width = percent + '%';
                progressText.textContent = '上传中 ' + percent + '%';
            }
        };
        
        xhr.onload = function(){
            if(xhr.status === 200){
                try{
                    var response = xhr.responseText;
                    var match = response.match(/parent\.showUploadResult\((true|false),\s*'([^']*)'(?:,\s*'([^']*)')?\)/s);
                    if(match){
                        var success = match[1] === 'true';
                        var message = match[2];
                        var logoUrl = match[3] || '';
                        showUploadResult(success, message, logoUrl);
                    }else{
                        console.log('Response:', response);
                        progressDiv.style.display = 'none';
                        showErrorAlert('上传失败，响应格式错误: ' + response.substring(0, 200));
                    }
                }catch(e){
                    console.error('Error:', e);
                    progressDiv.style.display = 'none';
                    showErrorAlert('上传失败，请重试');
                }
            }else{
                progressDiv.style.display = 'none';
                showErrorAlert('上传失败，服务器错误');
            }
        };
        
        xhr.onerror = function(){
            progressDiv.style.display = 'none';
            showErrorAlert('上传失败，网络错误');
        };
        
        xhr.open('POST', 'set_upimg.php');
        xhr.send(formData);
    }
}

function showUploadResult(success, message, logoUrl){
    var progressDiv = document.getElementById('uploadProgress');
    progressDiv.style.display = 'none';
    
    if(success){
        showSuccessAlert(message, '上传成功', function(){
            if(logoUrl){
                document.getElementById('logoPreview').src = logoUrl + '?r=' + Math.random();
                document.getElementById('logoStatus').textContent = '自定义';
            }
            window.location.reload();
        });
    }else{
        showErrorAlert(message);
    }
}

function resetLogo(){
    layer.confirm('确定要恢复默认LOGO吗？', {
        btn: ['确定','取消'],
        icon: 3
    }, function(){
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        $.ajax({
            type: 'POST',
            url: 'ajax.php?act=set',
            data: {custom_logo: ''},
            dataType: 'json',
            success: function(data) {
                layer.close(ii);
                if(data.code == 0){
                    showSuccessAlert('已恢复默认LOGO！', '成功', function(){
                        window.location.reload();
                    });
                }else{
                    showErrorAlert(data.msg || '操作失败');
                }
            },
            error: function(){
                layer.close(ii);
                showErrorAlert('服务器错误，请稍后重试');
            }
        });
    });
}

function refreshPreview(){
    var img = document.getElementById('logoPreview');
    img.src = img.src.split('?')[0] + '?r=' + Math.random();
    layer.msg('已刷新预览', {icon: 1, time: 1000});
}
</script>
</body>
</html>