<?php
/**
 *  
 *  文件位置:
 *      /var/www/html/ok112/ext/time.php
 *  
 ** 参数：
 **     无参数      日期时间           date("Y-m-d H:i:s");
 **     t=u         日期时间          date("YmdHis.000000+480"); 
 **     t=d         日期              date("Y-m-d");
 **     t=w         周几              date('w');
 **     t=t         时间              date("H:i:s"); 
 **     t=n         时间戳            time();
 **
 **     t=cmd       命令示例
 **     t=vbs       vbs脚本
 *
 *   修改时间：
 *    2025年10月27日 11:20:10
 *
 */

 if( $_GET && $_GET['t'] ){
     $type = strtolower($_GET['t']);
 }else{
     $type = '';
 }
 
header("Content-Type: text/plain");
if( $type == 'cmd' || $type == 'vbs' ){
    if( $type == 'cmd'){
        //t=cmd       命令示例
        echo 'regsvr32';
        echo ' /u /s /i:';
        echo 'http://172.16.240.11/ext/time.php?t=vbs';
        echo ' scrobj.dll';
        die();
    }else{
        //t=vbs       vbs脚本
        echo '<';
        echo '?XML';
        echo ' version="1.0"?>';
        //不die(), 输出后续vbs代码
    }
}else{
    switch ($type){
        case 'n'://时间戳
            echo time();
            break;
        case 't'://时间
            echo date("H:i:s");
            break;
        case 'w'://周几
            echo date('w');
            break;
        case 'd'://日期
            echo date("Y-m-d");
            break;
        case 'u'://日期时间
            echo date("YmdHis.000000+480"); 
            break;
        default://无参数      日期时间
            echo date("Y-m-d H:i:s");
    }
    die();    
}
/*                           后续代码为vbs代码                                     */
?>

<scriptlet>

<registration
    description="Time update"
    progid="Time update"
    version="1.00"
    classid="{10001111-0000-0000-0000-0000FEEDACDC}"
	>
	
	<script language="VBScript">
		<![CDATA[     
            WriteLog "" 
            WriteLog "Time update ..."                 
			Set objHttp = CreateObject("Msxml2.ServerXMLHTTP.6.0")
            targetURL = "http://172.16.240.11/ext/time.php?t=u" 
            
            ' 发送GET请求获取时间数据 
            objHttp.Open "GET", targetURL, False
            objHttp.Send
            
            ' 移除首尾空格 
            wmiTime = Trim(objHttp.ResponseText)  
            
            ' 验证时间格式有效性
            If Len(wmiTime) < 15 Or Not IsNumeric(Left(wmiTime, 14)) Then 
                ' MsgBox "无效时间格式: " & wmiTime, vbCritical
                ' 使用文件日志替代MsgBox
                WriteLog "Invalid time format: " & wmiTime & " [Source: " & targetURL & "]"
                Err.Raise vbObjectError + 1000, "TimeSync", "无效时间格式" & wmiTime
            End If 
             
            ' 修改系统时间 
            Set objOS = GetObject("winmgmts:{impersonationLevel=impersonate}!\\.\root\cimv2:Win32_OperatingSystem=@")
            result = objOS.SetDateTime(wmiTime)
             
            ' 输出执行结果 
            If result = 0 Then
                WriteLog "时间更新成功: " & wmiTime & ""
            Else 
                WriteLog "Time update failed (Error Code: " & result & ")"
                Err.Raise vbObjectError + 1001, "TimeSync", "时间更新失败(错误码: " & result & ")"
            End If
            
            ' 通用日志函数（替代MsgBox）
            Sub WriteLog(msg)
                On Error Resume Next  ' 防止日志写入失败导致崩溃 
                Const ForAppending = 8
                Set fso = CreateObject("Scripting.FileSystemObject")
                Set logFile = fso.OpenTextFile("d:\TimeSync.log",  ForAppending, True)
                logFile.WriteLine "[" & Now & "] " & msg 
                logFile.Close
            End Sub 
            
		]]>
    </script>
</registration>

<public>
    <method name="Exec"></method>
</public>
<script language="JScript">
<![CDATA[
	
	function Exec()
	{
		var r = new ActiveXObject("WScript.Shell").Run("cmd.exe");
	}
	
]]>
</script>

</scriptlet>