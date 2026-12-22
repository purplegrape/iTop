<?php

/**
 * Localized data
 *
 * @copyright Copyright (C) 2010-2024 Combodo SAS
 * @license    https://opensource.org/licenses/AGPL-3.0
 *
 * This file is part of iTop.
 *
 * iTop is free software; you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * iTop is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with iTop. If not, see <http://www.gnu.org/licenses/>
 */

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Core:DeletedObjectLabel' => '%1s (已删除)',
	'Core:DeletedObjectTip' => '对象已在 %1$s (%2$s) 被删除',

	'Core:UnknownObjectLabel' => '找不到对象 (类: %1$s, id: %2$d)',
	'Core:UnknownObjectTip' => '对象没有找到. 其可能已经被删除并且日志已经被清除.',

	'Core:UniquenessDefaultError' => '唯一性规则 \'%1$s\' 报错',
	'Core:CheckConsistencyError' => '一致性规则没有被遵守: %1$s',
	'Core:CheckValueError' => '属性 \'%1$s\' (%2$s)的未知值: %3$s',

	'Core:AttributeLinkedSet' => '对象数组',
	'Core:AttributeLinkedSet+' => '任何相同类型或子类型的对象',

	'Core:AttributeLinkedSetDuplicatesFound' => '字段 \'%1$s\' 内容重复: %2$s',

	'Core:AttributeDashboard' => '仪表盘',
	'Core:AttributeDashboard+' => '',

	'Core:AttributePhoneNumber' => '电话号码',
	'Core:AttributePhoneNumber+' => '',

	'Core:AttributeObsolescenceDate' => '报废日期',
	'Core:AttributeObsolescenceDate+' => '',

	'Core:AttributeTagSet' => '标签列表',
	'Core:AttributeTagSet+' => '',
	'Core:AttributeSet:placeholder' => '点击添加',
	'Core:Placeholder:CannotBeResolved' => '(%1$s : 无法解析)',
	'Core:AttributeClassAttCodeSet:ItemLabel:AttributeFromClass' => '%1$s (%2$s)',
	'Core:AttributeClassAttCodeSet:ItemLabel:AttributeFromOneChildClass' => '%1$s (来自 %3$s 的 %2$s)',
	'Core:AttributeClassAttCodeSet:ItemLabel:AttributeFromSeveralChildClasses' => '%1$s (来自子类的 %2$s)',

	'Core:AttributeCaseLog' => '日志',
	'Core:AttributeCaseLog+' => '',

	'Core:AttributeMetaEnum' => '计算型枚举',
	'Core:AttributeMetaEnum+' => '',

	'Core:AttributeLinkedSetIndirect' => '对象数组 (N-N)',
	'Core:AttributeLinkedSetIndirect+' => '相同类型的任何对象 [含子类型]',

	'Core:AttributeInteger' => '整数',
	'Core:AttributeInteger+' => '整数(可以为负)',

	'Core:AttributeDecimal' => '小数',
	'Core:AttributeDecimal+' => '小数(可以为负)',

	'Core:AttributeBoolean' => '布尔',
	'Core:AttributeBoolean+' => '',
	'Core:AttributeBoolean/Value:null' => '',
	'Core:AttributeBoolean/Value:yes' => '是',
	'Core:AttributeBoolean/Value:no' => '否',

	'Core:AttributeArchiveFlag' => '归档标识',
	'Core:AttributeArchiveFlag/Value:yes' => '是',
	'Core:AttributeArchiveFlag/Value:yes+' => '该对象仅在归档模式可见',
	'Core:AttributeArchiveFlag/Value:no' => '否',
	'Core:AttributeArchiveFlag/Label' => '已归档',
	'Core:AttributeArchiveFlag/Label+' => '',
	'Core:AttributeArchiveDate/Label' => '归档日期',
	'Core:AttributeArchiveDate/Label+' => '',

	'Core:AttributeObsolescenceFlag' => '废弃标识',
	'Core:AttributeObsolescenceFlag/Value:yes' => '是',
	'Core:AttributeObsolescenceFlag/Value:yes+' => '该对象排除在影响分析中, 并且在搜索结果中隐藏',
	'Core:AttributeObsolescenceFlag/Value:no' => '否',
	'Core:AttributeObsolescenceFlag/Label' => '废弃标识',
	'Core:AttributeObsolescenceFlag/Label+' => '基于其它属性动态计算',
	'Core:AttributeObsolescenceDate/Label' => '报废日期',
	'Core:AttributeObsolescenceDate/Label+' => '对象被认定为已废弃的大致日期',

	'Core:AttributeString' => '字符串',
	'Core:AttributeString+' => '字母数字组合的字符串',

	'Core:AttributeClass' => '对象类',
	'Core:AttributeClass+' => '',

	'Core:AttributeApplicationLanguage' => '用户语言',
	'Core:AttributeApplicationLanguage+' => '语言和国家/地区(EN US)',

	'Core:AttributeFinalClass' => '实例类 (自动)',
	'Core:AttributeFinalClass+' => '对象的真实类 (由系统内核自动维护)',

	'Core:AttributePassword' => '密码',
	'Core:AttributePassword+' => '外部设备的密码',

	'Core:AttributeEncryptedString' => '加密字符串',
	'Core:AttributeEncryptedString+' => '使用本地密钥加密的字符串',
	'Core:AttributeEncryptUnknownLibrary' => '未知的加密库 (%1$s)',
	'Core:AttributeEncryptFailedToDecrypt' => '** 解密报错 **',

	'Core:AttributeText' => '文本',
	'Core:AttributeText+' => '多行字符串',

	'Core:AttributeHTML' => 'HTML',
	'Core:AttributeHTML+' => 'HTML 字符串',

	'Core:AttributeEmailAddress' => '邮箱地址',
	'Core:AttributeEmailAddress+' => 'Email 地址',

	'Core:AttributeIPAddress' => 'IP 地址',
	'Core:AttributeIPAddress+' => 'IP 地址',

	'Core:AttributeOQL' => 'OQL',
	'Core:AttributeOQL+' => '对象查询语言表达式',

	'Core:AttributeEnum' => '枚举',
	'Core:AttributeEnum+' => '预定义的字母数字字符串',

	'Core:AttributeTemplateString' => '字符模板',
	'Core:AttributeTemplateString+' => '包含占位符的字符串',

	'Core:AttributeTemplateText' => '文本模板',
	'Core:AttributeTemplateText+' => '包含占位符的文本',

	'Core:AttributeTemplateHTML' => 'HTML 模板',
	'Core:AttributeTemplateHTML+' => '含有占位符的 HTML',

	'Core:AttributeDateTime' => '日期/时间',
	'Core:AttributeDateTime+' => '日期和时间 (年-月-日 时:分:秒)',
	'Core:AttributeDateTime?SmartSearch' => '
<p>
    日期格式:<br/>
    <b>%1$s</b><br/>
    例如: %2$s
</p>
<p>
运算符:<br/>
    <b>&gt;</b><em>日期</em><br/>
    <b>&lt;</b><em>日期</em><br/>
    <b>[</b><em>日期</em>,<em>日期</em><b>]</b>
</p>
<p>
如果省略时间,则默认为 00:00:00
</p>',

	'Core:AttributeDate' => '日期',
	'Core:AttributeDate+' => '日期 (年-月-日)',
	'Core:AttributeDate?SmartSearch' => '
<p>
    日期格式:<br/>
    <b>%1$s</b><br/>
    例如: %2$s
</p>
<p>
运算符:<br/>
    <b>&gt;</b><em>日期</em><br/>
    <b>&lt;</b><em>日期</em><br/>
    <b>[</b><em>日期</em>,<em>日期</em><b>]</b>
</p>',

	'Core:AttributeDeadline' => '截止日期',
	'Core:AttributeDeadline+' => '日期, 显示与当前的相对时间',

	'Core:AttributeExternalKey' => '外键',
	'Core:AttributeExternalKey+' => '外部键(或称外键)',

	'Core:AttributeHierarchicalKey' => '层级外键',
	'Core:AttributeHierarchicalKey+' => '指向父对象的外部键(外键)',

	'Core:AttributeExternalField' => '外部字段',
	'Core:AttributeExternalField+' => '映射到外键的字段',

	'Core:AttributeURL' => 'URL',
	'Core:AttributeURL+' => '绝对或相对的 URL 字符串',

	'Core:AttributeBlob' => '二进制数据',
	'Core:AttributeBlob+' => '任何二进制内容(文档)',

	'Core:AttributeOneWayPassword' => '单向密码',
	'Core:AttributeOneWayPassword+' => '单向加密 (或哈希) 的密码',

	'Core:AttributeTable' => '表',
	'Core:AttributeTable+' => '带索引的二维数组',

	'Core:AttributePropertySet' => '属性',
	'Core:AttributePropertySet+' => '非类型化的属性列表 (名称和值)',

	'Core:AttributeFriendlyName' => '昵称',
	'Core:AttributeFriendlyName+' => '自动创建的属性; 显示名称基于多个属性计算',

	'Core:FriendlyName-Label' => '全称',
	'Core:FriendlyName-Description' => '全称',

	'Core:AttributeTag' => '标签',
	'Core:AttributeTag+' => '',

	'Core:Context=REST/JSON' => 'REST',
	'Core:Context=Synchro' => '同步',
	'Core:Context=Setup' => '安装向导',
	'Core:Context=GUI:Console' => '终端',
	'Core:Context=CRON' => '定时任务',
	'Core:Context=GUI:Portal' => '门户',
]);

//////////////////////////////////////////////////////////////////////
// Classes in 'core/cmdb'
//////////////////////////////////////////////////////////////////////
//

//
// Class: CMDBChange
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:CMDBChange' => 'CMDB 变化跟踪',
	'Class:CMDBChange+' => '记录 CMDB 对象的任何变化',
	'Class:CMDBChange/Attribute:date' => '日期',
	'Class:CMDBChange/Attribute:date+' => '记录变更发生的日期和时间',
	'Class:CMDBChange/Attribute:userinfo' => '杂项信息',
	'Class:CMDBChange/Attribute:userinfo+' => '发起人定义的信息',
	'Class:CMDBChange/Attribute:origin/Value:interactive' => '图形界面交互',
	'Class:CMDBChange/Attribute:origin/Value:csv-import.php' => '使用脚本导入 CSV',
	'Class:CMDBChange/Attribute:origin/Value:csv-interactive' => '使用图形界面导入 CSV',
	'Class:CMDBChange/Attribute:origin/Value:email-processing' => '邮件处理',
	'Class:CMDBChange/Attribute:origin/Value:synchro-data-source' => '同步数据源',
	'Class:CMDBChange/Attribute:origin/Value:webservice-rest' => 'REST/JSON 服务',
	'Class:CMDBChange/Attribute:origin/Value:webservice-soap' => 'SOAP 服务',
	'Class:CMDBChange/Attribute:origin/Value:custom-extension' => '插件',
]);

//
// Class: CMDBChangeOp
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:CMDBChangeOp' => '修改操作跟踪',
	'Class:CMDBChangeOp+' => '记录某人某天对某个对象的修改',
	'Class:CMDBChangeOp/Attribute:change' => '变更',
	'Class:CMDBChangeOp/Attribute:change+' => '',
	'Class:CMDBChangeOp/Attribute:date' => '日期',
	'Class:CMDBChangeOp/Attribute:date+' => '记录修改的日期和时间',
	'Class:CMDBChangeOp/Attribute:userinfo' => '用户',
	'Class:CMDBChangeOp/Attribute:userinfo+' => '修改的实施者',
	'Class:CMDBChangeOp/Attribute:objclass' => '对象的类型',
	'Class:CMDBChangeOp/Attribute:objclass+' => '发生修改的对象类型',
	'Class:CMDBChangeOp/Attribute:objkey' => '对象id',
	'Class:CMDBChangeOp/Attribute:objkey+' => '发生变化的对象id',
	'Class:CMDBChangeOp/Attribute:finalclass' => 'CMDB 操作类型',
	'Class:CMDBChangeOp/Attribute:finalclass+' => '修改操作的类型',
]);

//
// Class: CMDBChangeOpCreate
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:CMDBChangeOpCreate' => '对象创建跟踪',
	'Class:CMDBChangeOpCreate+' => '记录对象的创建',
]);

//
// Class: CMDBChangeOpDelete
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:CMDBChangeOpDelete' => '对象删除跟踪',
	'Class:CMDBChangeOpDelete+' => '记录对象的删除',
]);

//
// Class: CMDBChangeOpSetAttribute
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:CMDBChangeOpSetAttribute' => '对象变化跟踪',
	'Class:CMDBChangeOpSetAttribute+' => '记录对象属性的变更',
	'Class:CMDBChangeOpSetAttribute/Attribute:attcode' => '属性',
	'Class:CMDBChangeOpSetAttribute/Attribute:attcode+' => '被修改对象的属性编码',
]);

//
// Class: CMDBChangeOpSetAttributeScalar
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:CMDBChangeOpSetAttributeScalar' => '属性变化跟踪',
	'Class:CMDBChangeOpSetAttributeScalar+' => '记录对象标量属性的变更',
	'Class:CMDBChangeOpSetAttributeScalar/Attribute:oldvalue' => '原值',
	'Class:CMDBChangeOpSetAttributeScalar/Attribute:oldvalue+' => '此属性之前的值',
	'Class:CMDBChangeOpSetAttributeScalar/Attribute:newvalue' => '新值',
	'Class:CMDBChangeOpSetAttributeScalar/Attribute:newvalue+' => '此属性的新值',
]);
// Used by CMDBChangeOp... & derived classes
Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Change:ObjectCreated' => '对象已被创建',
	'Change:ObjectDeleted' => '对象已被删除',
	'Change:ObjectModified' => '对象已被修改',
	'Change:TwoAttributesChanged' => '已编辑 %1$s 和 %2$s',
	'Change:ThreeAttributesChanged' => '已编辑 %1$s, %2$s 以及额外的1个',
	'Change:FourOrMoreAttributesChanged' => '已编辑 %1$s, %2$s 以及额外的 %3$s 个',
	'Change:AttName_SetTo_NewValue_PreviousValue_OldValue' => '%1$s 设置成 %2$s (原值: %3$s)',
	'Change:AttName_SetTo' => '%1$s 被设置成 %2$s',
	'Change:Text_AppendedTo_AttName' => '%1$s 被追加到 %2$s',
	'Change:AttName_Changed_PreviousValue_OldValue' => '%1$s 已修改, 原值: %2$s',
	'Change:AttName_Changed' => '%1$s 已被修改',
	'Change:AttName_EntryAdded' => '%1$s 已被修改, 新条目已添加: %2$s',
	'Change:State_Changed_NewValue_OldValue' => '从 %2$s 变为 %1$s',
	'Change:LinkSet:Added' => '已添加 %1$s',
	'Change:LinkSet:Removed' => '已移除 %1$s',
	'Change:LinkSet:Modified' => '已修改 %1$s',
]);

//
// Class: CMDBChangeOpSetAttributeBlob
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:CMDBChangeOpSetAttributeBlob' => '数据变化跟踪',
	'Class:CMDBChangeOpSetAttributeBlob+' => '记录数据变化',
	'Class:CMDBChangeOpSetAttributeBlob/Attribute:prevdata' => '原值',
	'Class:CMDBChangeOpSetAttributeBlob/Attribute:prevdata+' => '该数据之前的内容',
]);

//
// Class: CMDBChangeOpSetAttributeText
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:CMDBChangeOpSetAttributeText' => '文本内容跟踪',
	'Class:CMDBChangeOpSetAttributeText+' => '记录文本内容变化',
	'Class:CMDBChangeOpSetAttributeText/Attribute:prevdata' => '原值',
	'Class:CMDBChangeOpSetAttributeText/Attribute:prevdata+' => '该文本之前的内容',
]);

//
// Class: Event
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:Event' => '系统事件',
	'Class:Event+' => '应用程序的内部事件',
	'Class:Event/Attribute:message' => '消息',
	'Class:Event/Attribute:message+' => '消息的简短描述',
	'Class:Event/Attribute:date' => '日期',
	'Class:Event/Attribute:date+' => '记录的日期和时间',
	'Class:Event/Attribute:userinfo' => '用户信息',
	'Class:Event/Attribute:userinfo+' => '触发此事件的动作执行用户的身份',
	'Class:Event/Attribute:finalclass' => '事件类型',
	'Class:Event/Attribute:finalclass+' => '根本属性的名称',
]);

//
// Class: EventNotification
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:EventNotification' => '发送通知',
	'Class:EventNotification+' => '记录已发送通知',
	'Class:EventNotification/Attribute:trigger_id' => '触发器',
	'Class:EventNotification/Attribute:trigger_id+' => '',
	'Class:EventNotification/Attribute:action_id' => '操作',
	'Class:EventNotification/Attribute:action_id+' => '',
	'Class:EventNotification/Attribute:object_id' => '对象id',
	'Class:EventNotification/Attribute:object_id+' => '对象编号 (类型由触发器定义?)',
]);

//
// Class: EventNotificationEmail
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:EventNotificationEmail' => '已发送的邮件',
	'Class:EventNotificationEmail+' => '记录已发送的邮件',
	'Class:EventNotificationEmail/Attribute:to' => '收件人',
	'Class:EventNotificationEmail/Attribute:to+' => '',
	'Class:EventNotificationEmail/Attribute:cc' => '抄送',
	'Class:EventNotificationEmail/Attribute:cc+' => '',
	'Class:EventNotificationEmail/Attribute:bcc' => '密抄',
	'Class:EventNotificationEmail/Attribute:bcc+' => '',
	'Class:EventNotificationEmail/Attribute:from' => '发件人',
	'Class:EventNotificationEmail/Attribute:from+' => '消息发送者',
	'Class:EventNotificationEmail/Attribute:subject' => '主题',
	'Class:EventNotificationEmail/Attribute:subject+' => '',
	'Class:EventNotificationEmail/Attribute:body' => '正文',
	'Class:EventNotificationEmail/Attribute:body+' => '',
	'Class:EventNotificationEmail/Attribute:attachments' => '附件',
	'Class:EventNotificationEmail/Attribute:attachments+' => '',
]);

//
// Class: EventIssue
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:EventIssue' => '异常事件',
	'Class:EventIssue+' => '记录异常(警告、报错等)',
	'Class:EventIssue/Attribute:issue' => '异常',
	'Class:EventIssue/Attribute:issue+' => '发生了什么',
	'Class:EventIssue/Attribute:impact' => '影响',
	'Class:EventIssue/Attribute:impact+' => '造成了什么后果',
	'Class:EventIssue/Attribute:page' => '页面',
	'Class:EventIssue/Attribute:page+' => 'HTTP 入口地址',
	'Class:EventIssue/Attribute:arguments_post' => 'POST 参数',
	'Class:EventIssue/Attribute:arguments_post+' => 'HTTP POST 参数',
	'Class:EventIssue/Attribute:arguments_get' => 'URL 参数',
	'Class:EventIssue/Attribute:arguments_get+' => 'HTTP GET 参数',
	'Class:EventIssue/Attribute:callstack' => '调用栈',
	'Class:EventIssue/Attribute:callstack+' => '',
	'Class:EventIssue/Attribute:data' => '附加数据',
	'Class:EventIssue/Attribute:data+' => '更多信息',
]);

//
// Class: EventWebService
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:EventWebService' => 'Web 服务事件',
	'Class:EventWebService+' => '记录 Web 服务调用',
	'Class:EventWebService/Attribute:verb' => '操作',
	'Class:EventWebService/Attribute:verb+' => '操作名称',
	'Class:EventWebService/Attribute:result' => '调用结果',
	'Class:EventWebService/Attribute:result+' => '整体 成功/失败 状态',
	'Class:EventWebService/Attribute:log_info' => 'info 日志',
	'Class:EventWebService/Attribute:log_info+' => '返回的 info 日志',
	'Class:EventWebService/Attribute:log_warning' => 'warning 日志',
	'Class:EventWebService/Attribute:log_warning+' => '返回的 warning 日志',
	'Class:EventWebService/Attribute:log_error' => 'error 日志',
	'Class:EventWebService/Attribute:log_error+' => '返回的 error 日志',
	'Class:EventWebService/Attribute:data' => '返回的数据',
	'Class:EventWebService/Attribute:data+' => '接口返回的数据',
]);

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:EventRestService' => 'REST/JSON 调用',
	'Class:EventRestService+' => '记录 REST/JSON 服务调用',
	'Class:EventRestService/Attribute:operation' => '操作',
	'Class:EventRestService/Attribute:operation+' => '参数 \'operation\'',
	'Class:EventRestService/Attribute:version' => '版本',
	'Class:EventRestService/Attribute:version+' => '参数 \'version\'',
	'Class:EventRestService/Attribute:json_input' => '请求输入',
	'Class:EventRestService/Attribute:json_input+' => '参数 \'json_data\'',
	'Class:EventRestService/Attribute:code' => '返回码',
	'Class:EventRestService/Attribute:code+' => '结果代码',
	'Class:EventRestService/Attribute:json_output' => '响应输出',
	'Class:EventRestService/Attribute:json_output+' => 'HTTP 响应 (json)',
	'Class:EventRestService/Attribute:provider' => '处理器',
	'Class:EventRestService/Attribute:provider+' => '实现该操作的 PHP 类',
]);

//
// Class: EventLoginUsage
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:EventLoginUsage' => '登录使用情况',
	'Class:EventLoginUsage+' => '记录登录活动',
	'Class:EventLoginUsage/Attribute:user_id' => '登录名',
	'Class:EventLoginUsage/Attribute:user_id+' => '',
	'Class:EventLoginUsage/Attribute:contact_name' => '用户名',
	'Class:EventLoginUsage/Attribute:contact_name+' => '',
	'Class:EventLoginUsage/Attribute:contact_email' => '用户邮箱',
	'Class:EventLoginUsage/Attribute:contact_email+' => '用户的 Email 地址',
]);

//
// Class: EventNotificationNewsroom
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:EventNotificationNewsroom' => '已发送的消息',
	'Class:EventNotificationNewsroom+' => '记录已发送的消息',
	'Class:EventNotificationNewsroom/Attribute:title' => '标题',
	'Class:EventNotificationNewsroom/Attribute:title+' => '',
	'Class:EventNotificationNewsroom/Attribute:icon' => '图标',
	'Class:EventNotificationNewsroom/Attribute:icon+' => '',
	'Class:EventNotificationNewsroom/Attribute:priority' => '优先级',
	'Class:EventNotificationNewsroom/Attribute:priority+' => '',
	'Class:EventNotificationNewsroom/Attribute:priority/Value:1' => '关键',
	'Class:EventNotificationNewsroom/Attribute:priority/Value:1+' => '关键',
	'Class:EventNotificationNewsroom/Attribute:priority/Value:2' => '紧急',
	'Class:EventNotificationNewsroom/Attribute:priority/Value:2+' => '紧急',
	'Class:EventNotificationNewsroom/Attribute:priority/Value:3' => '重要',
	'Class:EventNotificationNewsroom/Attribute:priority/Value:3+' => '重要',
	'Class:EventNotificationNewsroom/Attribute:priority/Value:4' => '标准',
	'Class:EventNotificationNewsroom/Attribute:priority/Value:4+' => '标准',
	'Class:EventNotificationNewsroom/Attribute:url' => 'URL',
	'Class:EventNotificationNewsroom/Attribute:url+' => '',
	'Class:EventNotificationNewsroom/Attribute:read' => '已读',
	'Class:EventNotificationNewsroom/Attribute:read+' => '',
	'Class:EventNotificationNewsroom/Attribute:read/Value:no' => '否',
	'Class:EventNotificationNewsroom/Attribute:read/Value:no+' => '否',
	'Class:EventNotificationNewsroom/Attribute:read/Value:yes' => '是',
	'Class:EventNotificationNewsroom/Attribute:read/Value:yes+' => '是',
	'Class:EventNotificationNewsroom/Attribute:read_date' => '读取日期',
	'Class:EventNotificationNewsroom/Attribute:read_date+' => '',
	'Class:EventNotificationNewsroom/Attribute:contact_id' => '联系人',
	'Class:EventNotificationNewsroom/Attribute:contact_id+' => '',
]);

//
// Class: Action
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:Action'                                  => '操作',
	'Class:Action+'                                 => '用户定义的操作',
	'Class:Action/ComplementaryName'                => '%1$s: %2$s',
	'Class:Action/Attribute:name'                   => '操作名称',
	'Class:Action/Attribute:name+'                  => '任何可用于区分该操作与其它操作的有效值',
	'Class:Action/Attribute:description'            => '描述',
	'Class:Action/Attribute:description+'           => '关于此操作目的的详细解释, 仅供参考.',
	'Class:Action/Attribute:status'                 => '状态',
	'Class:Action/Attribute:status+'                => '是否正式环境?',
	'Class:Action/Attribute:status/Value:test'      => '正在测试',
	'Class:Action/Attribute:status/Value:test+'     => '',
	'Class:Action/Attribute:status/Value:enabled'   => '生产环境',
	'Class:Action/Attribute:status/Value:enabled+'  => '',
	'Class:Action/Attribute:status/Value:disabled'  => '停用',
	'Class:Action/Attribute:status/Value:disabled+' => '',
	'Class:Action/Attribute:trigger_list' => '相关的触发器',
	'Class:Action/Attribute:trigger_list+' => '此操作相关的触发器',
	'Class:Action/Attribute:asynchronous' => '异步',
	'Class:Action/Attribute:asynchronous+' => '此操作是否应在后台执行',
	'Class:Action/Attribute:asynchronous/Value:use_global_setting' => '使用全局设置',
	'Class:Action/Attribute:asynchronous/Value:yes' => '是',
	'Class:Action/Attribute:asynchronous/Value:no' => '否',
	'Class:Action/Attribute:finalclass' => '操作类型',
	'Class:Action/Attribute:finalclass+' => '根本属性的名称',
	'Action:WarningNoTriggerLinked' => '警告, 此动作没有关联任何触发器. 至少关联1个触发器才会启用.',
	'Action:last_executions_tab' => '最近执行记录',
	'Action:last_executions_tab_panel_title' => '此操作的执行记录 (%1$s)',
	'Action:last_executions_tab_limit_days' => '过去 %1$s天',
	'Action:last_executions_tab_limit_none' => '无限制',
]);

//
// Class: ActionNotification
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:ActionNotification' => '通知动作',
	'Class:ActionNotification+' => '通知动作(抽象类)',
	'Class:ActionNotification/Attribute:language' => '语言',
	'Class:ActionNotification/Attribute:language+' => '消息内的占位符($xxx$)渲染所用语言(状态、重要性、优先级等)',
]);

//
// Class: lnkActionNotificationToContact
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:lnkActionNotificationToContact' => '链接 通知动作/联系人',
	'Class:lnkActionNotificationToContact+' => '描述联系人与通知动作之间的订阅关系',
	'Class:lnkActionNotificationToContact/Attribute:contact_id' => '联系人',
	'Class:lnkActionNotificationToContact/Attribute:contact_id+' => '订阅(或退订)该通知的联系人',
	'Class:lnkActionNotificationToContact/Attribute:action_id' => '通知动作',
	'Class:lnkActionNotificationToContact/Attribute:action_id+' => '联系人至少接收过一次, 可订阅或退订的通知',
	'Class:lnkActionNotificationToContact/Attribute:trigger_id' => '触发器',
	'Class:lnkActionNotificationToContact/Attribute:trigger_id+' => '触发此通知的触发器',
	'Class:lnkActionNotificationToContact/Attribute:subscribed' => '已订阅',
	'Class:lnkActionNotificationToContact/Attribute:subscribed+' => '联系人是否退订 (否) 或订阅 (是,默认) 该通知',
]);

//
// Class: ActionEmail
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:ActionEmail'                                    => '邮件通知',
	'Class:ActionEmail+'                                   => '',
	'Class:ActionEmail/Attribute:status+'                  => '此状态将决定提醒谁: 
- 正在测试: 仅测试收件人, 
- 生产: 所有人 (收件人, 抄送和密送) 
- 禁用: 没有人',
	'Class:ActionEmail/Attribute:status/Value:test+'       => '仅测试收件人会被通知',
	'Class:ActionEmail/Attribute:status/Value:enabled+'    => '通知所有人, 包含抄送和秘抄',
	'Class:ActionEmail/Attribute:status/Value:disabled+'   => '不发送邮件通知',
	'Class:ActionEmail/Attribute:test_recipient'           => '测试收件人',
	'Class:ActionEmail/Attribute:test_recipient+'          => '通知为测试中时将使用此邮件地址, 而不是收件人, 抄送和密送',
	'Class:ActionEmail/Attribute:from'                     => '发件人 (邮箱)',
	'Class:ActionEmail/Attribute:from+'                    => '固定的邮箱地址或者类似$this->agent_id->email$的占位符.
有些邮件服务器可能不接收占位符.',
	'Class:ActionEmail/Attribute:from_label'               => '发件人 (显示名)',
	'Class:ActionEmail/Attribute:from_label+'              => '固定的显示名或者类似 $this->agent_id->friendlyname$ 的占位符',
	'Class:ActionEmail/Attribute:reply_to'                 => '回复至 (邮箱)',
	'Class:ActionEmail/Attribute:reply_to+'                => '固定的邮箱地址或者类似 $this->team_id->email$ 的占位符.
如果忽略则使用发件人 (邮箱).',
	'Class:ActionEmail/Attribute:reply_to_label'           => '回复至 (显示名)',
	'Class:ActionEmail/Attribute:reply_to_label+'          => '固定的显示名或者类似 $this->team_id->friendlyname$ 的占位符.
如果忽略则使用发件人 (显示名).',
	'Class:ActionEmail/Attribute:to'                       => '收件人',
	'Class:ActionEmail/Attribute:to+'                      => '收件人: OQL 查询, 返回带有邮箱字段的对象.
编辑时可点击放大镜图标获取参考示例.
可以用在 OQL 中使用: this->attribute_code 引用已触发通知的对象的属性编码. 点击播放按钮可测试 OQL 语法.',
	'Class:ActionEmail/Attribute:cc'                       => '抄送',
	'Class:ActionEmail/Attribute:cc+'                      => '抄送: OQL 查询, 返回带有邮箱字段的对象.
编辑时可点击放大镜图标获取参考示例.
可以用在 OQL 中使用: this->attribute_code 引用已触发通知的对象的属性编码. 点击播放按钮可测试 OQL 语法.',
	'Class:ActionEmail/Attribute:bcc'                      => '密抄',
	'Class:ActionEmail/Attribute:bcc+'                     => '密送: OQL 查询, 返回带有邮箱字段的对象.
编辑时可点击放大镜图标获取参考示例',
	'Class:ActionEmail/Attribute:subject'                  => '主题',
	'Class:ActionEmail/Attribute:subject+'                 => '邮件主题. 可包含类似 $this->attribute_code$ 的占位符',
	'Class:ActionEmail/Attribute:body'                     => '正文',
	'Class:ActionEmail/Attribute:body+'                    => '邮件正文. 可包含以下占位符:
- $this->attribute_code$ 触发通知的对象的任何属性,
- $this->html(attribute_code)$ 内容同上但是使用 html 格式,
- $this->hyperlink()$ 触发通知的对象的控制台链接,
- $this->hyperlink(portal)$ 触发通知的对象的门户链接,
- $this->head_html(case_log_attribute)$ 系统日志中的最新一条 html 格式的回复,
- $this->attribute_external_key->attribute$ 任何远程属性的递归语法,
- $current_contact->attribute$ 触发通知的用户的属性',
	'Class:ActionEmail/Attribute:importance'               => '重要性',
	'Class:ActionEmail/Attribute:importance+'              => '生成邮件的重要性标签设置',
	'Class:ActionEmail/Attribute:importance/Value:low'     => '低',
	'Class:ActionEmail/Attribute:importance/Value:low+'    => '',
	'Class:ActionEmail/Attribute:importance/Value:normal'  => '普通',
	'Class:ActionEmail/Attribute:importance/Value:normal+' => '',
	'Class:ActionEmail/Attribute:importance/Value:high'    => '高',
	'Class:ActionEmail/Attribute:importance/Value:high+'   => '',
	'Class:ActionEmail/Attribute:language'                 => '语言',
	'Class:ActionEmail/Attribute:language+'                => '在邮件中 (状态, 重要性, 优先级, 等等) 所使用的占位符 ($xxx$) 的语言',
	'Class:ActionEmail/Attribute:html_template'            => 'HTML 模板',
	'Class:ActionEmail/Attribute:html_template+'           => '绑定在以下 \'正文\' 属性内容上的可选 HTML 模板, 用于定制邮件布局 (在模板中, \'正文\' 属性的内容将会被占位符 $content$ 替换)',
	'Class:ActionEmail/Attribute:ignore_notify'            => '忽略通知标记',
	'Class:ActionEmail/Attribute:ignore_notify+'           => '如果设置为 \'是\' 则联系人的 \'通知\' 标记将不生效.',
	'Class:ActionEmail/Attribute:ignore_notify/Value:no'   => '否',
	'Class:ActionEmail/Attribute:ignore_notify/Value:yes'  => '是',
	'ActionEmail:main'                                     => '消息',
	'ActionEmail:trigger'                                  => '触发器',
	'ActionEmail:recipients'                               => '联系人',
	'ActionEmail:preview_tab'                              => '预览',
	'ActionEmail:preview_tab+'                             => '预览邮件模板',
	'ActionEmail:preview_warning'                          => '实际收到的邮件在客户端中可能与当前在浏览器中的预览有所不同.',
	'ActionEmail:preview_more_info'                        => '如需了解更多邮件客户端支持的 CSS 特性, 请参阅 %1$s',
	'ActionEmail:content_placeholder_missing'              => '占位符 "%1$s" 在 HTML 中不存在. 字段 "%2$s" 的内容将不会包含在生成的邮件中.',
]);

//
// Class: ActionNewsroom
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'ActionNewsroom:trigger' => '触发器',
	'ActionNewsroom:content' => '消息',
	'ActionNewsroom:settings' => '设置',
	'Class:ActionNewsroom' => '消息中心的通知',
	'Class:ActionNewsroom+' => '',
	'Class:ActionNewsroom/Attribute:title' => '标题',
	'Class:ActionNewsroom/Attribute:title+' => '消息标题. 可以包含占位符如 $this->attribute_code$',
	'Class:ActionNewsroom/Attribute:message' => '消息',
	'Class:ActionNewsroom/Attribute:message+' => '消息内容, 使用 Markdown 格式而非 HTML. 可以包含以下占位符:
- $this->attribute_code$ 触发通知的对象的任意属性,
- $this->attribute_external_key->attribute$ 用于任何远程属性的递归语法,
- $current_contact->attribute$ 触发通知的人员的属性',
	'Class:ActionNewsroom/Attribute:icon' => '图标',
	'Class:ActionNewsroom/Attribute:icon+' => '消息中心靠近消息位置显示的图标.
- 如果已填写, 则使用自定义图标
- 或者, 若存在触发对象, 则使用该触发对象的图标(例如:人物的头像)
- 或者, 使用触发对象类型的图标
- 其它情况, 将使用应用的 logo',
	'Class:ActionNewsroom/Attribute:priority' => '优先级',
	'Class:ActionNewsroom/Attribute:priority+' => '消息将按优先级降序排列, 当在消息中心弹出窗口中显示时',
	'Class:ActionNewsroom/Attribute:priority/Value:1' => '严重',
	'Class:ActionNewsroom/Attribute:priority/Value:1+' => '严重',
	'Class:ActionNewsroom/Attribute:priority/Value:2' => '紧急',
	'Class:ActionNewsroom/Attribute:priority/Value:2+' => '紧急',
	'Class:ActionNewsroom/Attribute:priority/Value:3' => '重要',
	'Class:ActionNewsroom/Attribute:priority/Value:3+' => '重要',
	'Class:ActionNewsroom/Attribute:priority/Value:4' => '标准',
	'Class:ActionNewsroom/Attribute:priority/Value:4+' => '标准',
	'Class:ActionNewsroom/Attribute:test_recipient_id' => '测试收件人',
	'Class:ActionNewsroom/Attribute:test_recipient_id+' => '测试通知时使用的人员,用于替代真实收件人',
	'Class:ActionNewsroom/Attribute:recipients' => '收件人',
	'Class:ActionNewsroom/Attribute:recipients+' => '返回联系人的 OQL 查询',
	'Class:ActionNewsroom/Attribute:url' => 'URL',
	'Class:ActionNewsroom/Attribute:url+' => '默认情况下, 它指向触发该通知的对象. 但您也可以指定自定义 URL.',
]);

//
// Class: Trigger
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:Trigger'                        => '触发器',
	'Class:Trigger+'                       => '自定义事件处理',
	'Class:Trigger/ComplementaryName'      => '%1$s, %2$s',
	'Class:Trigger/Attribute:description'  => '描述',
	'Class:Trigger/Attribute:description+' => '简短描述',
	'Class:Trigger/Attribute:action_list'  => '触发的操作',
	'Class:Trigger/Attribute:action_list+' => '此触发器激活后要执行的操作',
	'Class:Trigger/Attribute:finalclass'   => '触发器类型',
	'Class:Trigger/Attribute:finalclass+'  => '根本属性的名称',
	'Class:Trigger/Attribute:context'      => '上下文',
	'Class:Trigger/Attribute:context+'     => '允许此触发器开启的上下文',
	'Class:Trigger/Attribute:complement'   => '其它信息',
	'Class:Trigger/Attribute:complement+'  => '此触发器提供的更多信息, 使用英文',
	'Class:Trigger/Attribute:subscription_policy'  => '订阅策略',
	'Class:Trigger/Attribute:subscription_policy+' => '允许用户从触发器取消订阅',
	'Class:Trigger/Attribute:subscription_policy/Value:allow_no_channel' => '允许完全取消订阅',
	'Class:Trigger/Attribute:subscription_policy/Value:force_at_least_one_channel' => '强制至少选择一个通道 (消息或邮件)',
	'Class:Trigger/Attribute:subscription_policy/Value:force_all_channels' => '拒绝取消订阅',
]);

//
// Class: TriggerOnObject
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:TriggerOnObject'                         => '触发器 (基于对象类型)',
	'Class:TriggerOnObject+'                        => '在指定类型对象上的触发器',
	'Class:TriggerOnObject/Attribute:target_class'  => '目标类型',
	'Class:TriggerOnObject/Attribute:target_class+' => '可激活此触发器的类',
	'Class:TriggerOnObject/Attribute:filter'        => '筛选器',
	'Class:TriggerOnObject/Attribute:filter+'       => '限定可激活触发器的对象',
	'TriggerOnObject:WrongFilterQuery'              => '错误的筛选查询: %1$s',
	'TriggerOnObject:WrongFilterClass'              => '筛选后查询返回的对象必须是 "%1$s"',
]);

//
// Class: TriggerOnPortalUpdate
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:TriggerOnPortalUpdate' => '触发器 (工单被更新时)',
	'Class:TriggerOnPortalUpdate+' => '终端用户更新工单时触发',
]);

//
// Class: TriggerOnStateChange
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:TriggerOnStateChange' => '触发器 (当状态变化时)',
	'Class:TriggerOnStateChange+' => '当对象状态变化时触发',
	'Class:TriggerOnStateChange/Attribute:state' => '状态',
	'Class:TriggerOnStateChange/Attribute:state+' => '',
]);

//
// Class: TriggerOnStateEnter
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:TriggerOnStateEnter' => '触发器 (进入指定状态)',
	'Class:TriggerOnStateEnter+' => '对象进入指定状态时触发',
]);

//
// Class: TriggerOnStateLeave
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:TriggerOnStateLeave' => '触发器 (离开指定状态时)',
	'Class:TriggerOnStateLeave+' => '对象离开指定状态时触发',
]);

//
// Class: TriggerOnObjectCreate
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:TriggerOnObjectCreate' => '触发器 (对象被创建时)',
	'Class:TriggerOnObjectCreate+' => '对象创建时触发',
]);

//
// Class: TriggerOnObjectDelete
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:TriggerOnObjectDelete' => '触发器 (对象被删除时)',
	'Class:TriggerOnObjectDelete+' => '指定类型或子类型对象删除时的触发器',
]);

//
// Class: TriggerOnObjectUpdate
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:TriggerOnObjectUpdate' => '触发器 (对象被更新时)',
	'Class:TriggerOnObjectUpdate+' => '指定类型或子类型对象更新时的触发器',
	'Class:TriggerOnObjectUpdate/Attribute:target_attcodes' => '目标字段',
	'Class:TriggerOnObjectUpdate/Attribute:target_attcodes+' => '',
]);

//
// Class: TriggerOnObjectMention
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:TriggerOnObjectMention' => '触发器 (对象被提及时)',
	'Class:TriggerOnObjectMention+' => '指定类型或子类型对象在属性日志中提及 (@xxx) 时的触发器',
	'Class:TriggerOnObjectMention/Attribute:mentioned_filter' => '被提及对象筛选器',
	'Class:TriggerOnObjectMention/Attribute:mentioned_filter+' => '限定将激活此触发器的提及对象. 如果为空则任何类的提及对象将激活此触发器.',
]);

//
// Class: TriggerOnAttributeBlobDownload
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:TriggerOnAttributeBlobDownload' => '触发器 (对象文档被下载时)',
	'Class:TriggerOnAttributeBlobDownload+' => '指定类型或子类型对象的文档下载时的触发器',
	'Class:TriggerOnAttributeBlobDownload/Attribute:target_attcodes' => '目标字段',
	'Class:TriggerOnAttributeBlobDownload/Attribute:target_attcodes+' => '',
]);

//
// Class: TriggerOnThresholdReached
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:TriggerOnThresholdReached' => '触发器 (基于阈值)',
	'Class:TriggerOnThresholdReached+' => '当达到某个阈值时触发',
	'Class:TriggerOnThresholdReached/Attribute:stop_watch_code' => '计时器',
	'Class:TriggerOnThresholdReached/Attribute:stop_watch_code+' => '',
	'Class:TriggerOnThresholdReached/Attribute:threshold_index' => '阈值',
	'Class:TriggerOnThresholdReached/Attribute:threshold_index+' => '',
]);

//
// Class: lnkTriggerAction
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:lnkTriggerAction' => '链接 操作/触发器',
	'Class:lnkTriggerAction+' => '链接触发器和操作',
	'Class:lnkTriggerAction/Attribute:action_id' => '操作',
	'Class:lnkTriggerAction/Attribute:action_id+' => '要执行的操作',
	'Class:lnkTriggerAction/Attribute:action_name' => '操作',
	'Class:lnkTriggerAction/Attribute:action_name+' => '',
	'Class:lnkTriggerAction/Attribute:trigger_id' => '触发器',
	'Class:lnkTriggerAction/Attribute:trigger_id+' => '',
	'Class:lnkTriggerAction/Attribute:trigger_name' => '触发器',
	'Class:lnkTriggerAction/Attribute:trigger_name+' => '',
	'Class:lnkTriggerAction/Attribute:order' => '顺序',
	'Class:lnkTriggerAction/Attribute:order+' => '操作的执行顺序',
]);

//
// Synchro Data Source
//
Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:SynchroDataSource'                                                       => '同步数据源',
	'Class:SynchroDataSource/Attribute:name'                                        => '同步数据源名称',
	'Class:SynchroDataSource/Attribute:name+'                                       => '',
	'Class:SynchroDataSource/Attribute:description'                                 => '描述',
	'Class:SynchroDataSource/Attribute:status'                                      => '状态',
	'Class:SynchroDataSource/Attribute:scope_class'                                 => '目标类',
	'Class:SynchroDataSource/Attribute:scope_class+'                                => '一个同步数据源只能向单个 '.ITOP_APPLICATION_SHORT.' 类导入数据',
	'Class:SynchroDataSource/Attribute:user_id'                                     => '用户',
	'Class:SynchroDataSource/Attribute:notify_contact_id'                           => '通知联系人',
	'Class:SynchroDataSource/Attribute:notify_contact_id+'                          => '发生错误时要通知的联系人',
	'Class:SynchroDataSource/Attribute:url_icon'                                    => '图标链接',
	'Class:SynchroDataSource/Attribute:url_icon+'                                   => '指向小图标的链接, 用于表示与 '.ITOP_APPLICATION_SHORT.' 同步的应用.
该图标会显示在 '.ITOP_APPLICATION_SHORT.' 同步对象的“锁定”图标提示框中',
	'Class:SynchroDataSource/Attribute:url_application'                             => '外部应用对象链接',
	'Class:SynchroDataSource/Attribute:url_application+'                            => '指向外部应用中对应对象的链接, 该对象与 '.ITOP_APPLICATION_SHORT.' 中的对象同步.
可用占位符: $this->attribute$ 和 $replica->primary_key$.
该链接会显示在 '.ITOP_APPLICATION_SHORT.' 同步对象的“锁定”图标提示框中',
	'Class:SynchroDataSource/Attribute:reconciliation_policy'                       => '匹配策略',
	'Class:SynchroDataSource/Attribute:reconciliation_policy+'                      => '"使用属性": 根据标记为“用于匹配”的同步属性, 将副本与 '.ITOP_APPLICATION_SHORT.' 对象进行匹配.
"使用主键": 副本的 primary_key 列应包含 '.ITOP_APPLICATION_SHORT.' 对象的标识符',
	'Class:SynchroDataSource/Attribute:full_load_periodicity'                       => '全量加载间隔',
	'Class:SynchroDataSource/Attribute:full_load_periodicity+'                      => '至少每隔此处指定的时间, 重新加载一次全部数据',
	'Class:SynchroDataSource/Attribute:action_on_zero'                              => '未找到对象时的操作',
	'Class:SynchroDataSource/Attribute:action_on_zero+'                             => '查询未返回对象时执行的操作',
	'Class:SynchroDataSource/Attribute:action_on_one'                               => '找到一个对象时的操作',
	'Class:SynchroDataSource/Attribute:action_on_one+'                              => '查询恰好返回一个对象时执行的操作',
	'Class:SynchroDataSource/Attribute:action_on_multiple'                          => '找到多个对象时的操作',
	'Class:SynchroDataSource/Attribute:action_on_multiple+'                         => '查询返回多个对象时执行的操作',
	'Class:SynchroDataSource/Attribute:user_delete_policy'                          => '允许删除同步对象的用户',
	'Class:SynchroDataSource/Attribute:user_delete_policy+'                         => '有权删除同步对象的用户范围',
	'Class:SynchroDataSource/Attribute:delete_policy/Value:never'                   => '没有人',
	'Class:SynchroDataSource/Attribute:delete_policy/Value:depends'                 => '仅管理员',
	'Class:SynchroDataSource/Attribute:delete_policy/Value:always'                  => '所有授权用户',
	'Class:SynchroDataSource/Attribute:delete_policy_update'                        => '更新规则',
	'Class:SynchroDataSource/Attribute:delete_policy_update+'                       => '"field_name:value;" 列表:
"field_name" 必须是目标类型的合法字段.
"value" 必须是该字段的授权值.',
	'Class:SynchroDataSource/Attribute:delete_policy_retention'                     => '保留期限',
	'Class:SynchroDataSource/Attribute:delete_policy_retention+'                    => '对象被标记为废弃后, 到实际删除前的保留时长',
	'Class:SynchroDataSource/Attribute:database_table_name'                         => '数据表',
	'Class:SynchroDataSource/Attribute:database_table_name+'                        => '用于存储同步数据的表名. 留空时, 系统会自动生成默认名称.',
	'Class:SynchroDataSource/Attribute:status/Value:implementation'                 => '实施中',
	'Class:SynchroDataSource/Attribute:status/Value:obsolete'                       => '已废弃',
	'Class:SynchroDataSource/Attribute:status/Value:production'                     => '生产环境',
	'Class:SynchroDataSource/Attribute:scope_restriction'                           => '限定范围',
	'Class:SynchroDataSource/Attribute:reconciliation_policy/Value:use_attributes'  => '使用属性',
	'Class:SynchroDataSource/Attribute:reconciliation_policy/Value:use_primary_key' => '使用主键字段',
	'Class:SynchroDataSource/Attribute:action_on_zero/Value:create'                 => '创建',
	'Class:SynchroDataSource/Attribute:action_on_zero/Value:error'                  => '报错',
	'Class:SynchroDataSource/Attribute:action_on_one/Value:error'                   => '报错',
	'Class:SynchroDataSource/Attribute:action_on_one/Value:update'                  => '更新',
	'Class:SynchroDataSource/Attribute:action_on_multiple/Value:create'             => '创建',
	'Class:SynchroDataSource/Attribute:action_on_multiple/Value:error'              => '报错',
	'Class:SynchroDataSource/Attribute:action_on_multiple/Value:take_first'         => '取第一条 (可能是随机项)',
	'Class:SynchroDataSource/Attribute:delete_policy'                               => '删除策略',
	'Class:SynchroDataSource/Attribute:delete_policy+'                              => '副本被标记为废弃后要执行的操作:
"忽略": 无操作, 关联对象保持原值.
"删除": 删除关联对象 (以及数据表中的同步数据).
"更新": 按照规则更新关联对象 (见下).
"先更新再删除": 应用 "更新规则". 当达到保留期限后执行 "删除"',
	'Class:SynchroDataSource/Attribute:delete_policy/Value:delete'                  => '删除',
	'Class:SynchroDataSource/Attribute:delete_policy/Value:ignore'                  => '忽略',
	'Class:SynchroDataSource/Attribute:delete_policy/Value:update'                  => '更新',
	'Class:SynchroDataSource/Attribute:delete_policy/Value:update_then_delete'      => '先更新再删除',
	'Class:SynchroDataSource/Attribute:attribute_list'                              => '属性列表',
	'Class:SynchroDataSource/Attribute:user_delete_policy/Value:administrators'     => '仅管理员',
	'Class:SynchroDataSource/Attribute:user_delete_policy/Value:everybody'          => '所有有权删除此对象的用户',
	'Class:SynchroDataSource/Attribute:user_delete_policy/Value:nobody'             => '没有人',

	'SynchroDataSource:Description'                                            => '描述',
	'SynchroDataSource:Reconciliation'                                         => '搜索 &amp; 匹配',
	'SynchroDataSource:Deletion'                                               => '删除规则',
	'SynchroDataSource:Status'                                                 => '状态',
	'SynchroDataSource:Information'                                            => '信息',
	'SynchroDataSource:Definition'                                             => '定义',
	'Core:SynchroAttributes'                                                   => '属性',
	'Core:SynchroStatus'                                                       => '状态',
	'Core:Synchro:ErrorsLabel'                                                 => '错误',
	'Core:Synchro:CreatedLabel'                                                => '已创建',
	'Core:Synchro:ModifiedLabel'                                               => '已修改',
	'Core:Synchro:UnchangedLabel'                                              => '保持不变',
	'Core:Synchro:ReconciledErrorsLabel'                                       => '错误',
	'Core:Synchro:ReconciledLabel'                                             => '已匹配',
	'Core:Synchro:ReconciledNewLabel'                                          => '已创建',
	'Core:SynchroReconcile:Yes'                                                => '是',
	'Core:SynchroReconcile:No'                                                 => '否',
	'Core:SynchroUpdate:Yes'                                                   => '是',
	'Core:SynchroUpdate:No'                                                    => '否',
	'Core:Synchro:LastestStatus'                                               => '最新状态',
	'Core:Synchro:History'                                                     => '同步历史',
	'Core:Synchro:NeverRun'                                                    => '同步从未运行过. 尚无日志.',
	'Core:Synchro:SynchroEndedOn_Date'                                         => '最后一次同步结束于 %1$s.',
	'Core:Synchro:SynchroRunningStartedOn_Date'                                => '开始于 %1$s 的同步仍在运行中...',
	'Core:Synchro:label_repl_ignored'                                          => '已忽略 (%1$s)',
	'Core:Synchro:label_repl_disappeared'                                      => '已消失 (%1$s)',
	'Core:Synchro:label_repl_existing'                                         => '已存在 (%1$s)',
	'Core:Synchro:label_repl_new'                                              => '新建 (%1$s)',
	'Core:Synchro:label_obj_deleted'                                           => '已删除 (%1$s)',
	'Core:Synchro:label_obj_obsoleted'                                         => '已废弃 (%1$s)',
	'Core:Synchro:label_obj_disappeared_errors'                                => '错误 (%1$s)',
	'Core:Synchro:label_obj_disappeared_no_action'                             => '无操作 (%1$s)',
	'Core:Synchro:label_obj_unchanged'                                         => '保持不变 (%1$s)',
	'Core:Synchro:label_obj_updated'                                           => '已更新 (%1$s)',
	'Core:Synchro:label_obj_updated_errors'                                    => '错误 (%1$s)',
	'Core:Synchro:label_obj_new_unchanged'                                     => '保持不变 (%1$s)',
	'Core:Synchro:label_obj_new_updated'                                       => '已更新 (%1$s)',
	'Core:Synchro:label_obj_created'                                           => '已创建 (%1$s)',
	'Core:Synchro:label_obj_new_errors'                                        => '错误 (%1$s)',
	'Core:SynchroLogTitle'                                                     => '%1$s - %2$s',
	'Core:Synchro:Nb_Replica'                                                  => '已处理副本数: %1$s',
	'Core:Synchro:Nb_Class:Objects'                                            => '%1$s: %2$s',
	'Class:SynchroDataSource/Error:AtLeastOneReconciliationKeyMustBeSpecified' => '至少需要指定一个匹配键, 或将匹配策略设为使用主键.',
	'Class:SynchroDataSource/Error:DeleteRetentionDurationMustBeSpecified'     => '必须设置删除保留期限, 因为对象标记为废弃后还需等待一段时间才会删除.',
	'Class:SynchroDataSource/Error:DeletePolicyUpdateMustBeSpecified'          => '废弃对象需要更新, 但尚未指定更新规则.',
	'Class:SynchroDataSource/Error:DataTableAlreadyExists'                     => '数据库中已存在数据表 %1$s. 请为同步数据表指定其他名称.',
	'Core:SynchroReplica:PublicData'                                           => '公开数据',
	'Core:SynchroReplica:PrivateDetails'                                       => '私有详情',
	'Core:SynchroReplica:BackToDataSource'                                     => '返回同步数据源: %1$s',
	'Core:SynchroReplica:ListOfReplicas'                                       => '副本列表',
	'Core:SynchroAttExtKey:ReconciliationById'                                 => 'id (主键)',
	'Core:SynchroAtt:attcode'                                                  => '属性',
	'Core:SynchroAtt:attcode+'                                                 => '对象字段',
	'Core:SynchroAtt:reconciliation'                                           => '用于匹配?',
	'Core:SynchroAtt:reconciliation+'                                          => '用于搜索并匹配对象',
	'Core:SynchroAtt:update'                                                   => '更新?',
	'Core:SynchroAtt:update+'                                                  => '用于更新对象',
	'Core:SynchroAtt:update_policy'                                            => '更新策略',
	'Core:SynchroAtt:update_policy+'                                           => '更新对象字段时采用的策略',
	'Core:SynchroAtt:reconciliation_attcode'                                   => '匹配键',
	'Core:SynchroAtt:reconciliation_attcode+'                                  => '用于匹配外部键的属性编码',
	'Core:SyncDataExchangeComment'                                             => '(数据同步)',
	'Core:Synchro:ListOfDataSources'                                           => '数据源列表:',
	'Core:Synchro:LastSynchro'                                                 => '最新同步:',
	'Core:Synchro:ThisObjectIsSynchronized'                                    => '此对象已与外部数据源同步',
	'Core:Synchro:TheObjectWasCreatedBy_Source'                                => '此对象由外部数据源 %1$s <b>创建</b>',
	'Core:Synchro:TheObjectCanBeDeletedBy_Source'                              => '此对象可由外部数据源 %1$s <b>删除</b>',
	'Core:Synchro:TheObjectCannotBeDeletedByUser_Source'                       => '此对象属于外部数据源 %1$s, 您<b>无法删除此对象</b>',
	'TitleSynchroExecution'                                                    => '同步执行记录',
	'Class:SynchroDataSource:DataTable'                                        => '数据库表: %1$s',
	'Core:SyncDataSourceObsolete'                                              => '此数据源已标记为废弃. 操作已取消.',
	'Core:SyncDataSourceAccessRestriction'                                     => '只有管理员或数据源中指定的用户可以执行此操作. 操作已取消.',
	'Core:SyncTooManyMissingReplicas'                                          => '所有记录都已有一段时间未更新(这些对象可能已被全部删除). 请检查写入同步表的进程是否仍在运行. 操作已取消.',
	'Core:SyncSplitModeCLIOnly'                                                => '只能在 CLI 模式下分批执行同步',
	'Core:Synchro:ListReplicas_AllReplicas_Errors_Warnings'                    => '%1$s 个副本, %2$s 个错误, %3$s 个警告.',
	'Core:SynchroReplica:TargetObject'                                         => '已同步的对象: %1$s',
	'Class:AsyncSendEmail'                                                     => '邮箱 (异步)',
	'Class:AsyncSendEmail/Attribute:to'                                        => '收件人',
	'Class:AsyncSendEmail/Attribute:subject'                                   => '主题',
	'Class:AsyncSendEmail/Attribute:body'                                      => '正文',
	'Class:AsyncSendEmail/Attribute:header'                                    => '邮件头',
	'Class:CMDBChangeOpSetAttributeOneWayPassword'                             => '加密密码',
	'Class:CMDBChangeOpSetAttributeOneWayPassword/Attribute:prev_pwd'          => '原值',
	'Class:CMDBChangeOpSetAttributeEncrypted'                                  => '加密字段',
	'Class:CMDBChangeOpSetAttributeEncrypted/Attribute:prevstring'             => '原值',
	'Class:CMDBChangeOpSetAttributeCaseLog'                                    => '系统日志',
	'Class:CMDBChangeOpSetAttributeCaseLog/Attribute:lastentry'                => '最新条目',
	'Class:SynchroAttribute'                                                   => '同步属性',
	'Class:SynchroAttribute/Attribute:sync_source_id'                          => '同步数据源',
	'Class:SynchroAttribute/Attribute:attcode'                                 => '属性编码',
	'Class:SynchroAttribute/Attribute:update'                                  => '更新',
	'Class:SynchroAttribute/Attribute:reconcile'                               => '匹配',
	'Class:SynchroAttribute/Attribute:update_policy'                           => '更新策略',
	'Class:SynchroAttribute/Attribute:update_policy/Value:master_locked'       => '已锁定',
	'Class:SynchroAttribute/Attribute:update_policy/Value:master_unlocked'     => '未锁定',
	'Class:SynchroAttribute/Attribute:update_policy/Value:write_if_empty'      => '如果为空则初始化',
	'Class:SynchroAttribute/Attribute:finalclass'                              => '类',
	'Class:SynchroAttExtKey'                                                   => '同步属性 (外键)',
	'Class:SynchroAttExtKey/Attribute:reconciliation_attcode'                  => '匹配属性',
	'Class:SynchroAttLinkSet'                                                  => '同步属性 (链集)',
	'Class:SynchroAttLinkSet/Attribute:row_separator'                          => '行分隔符',
	'Class:SynchroAttLinkSet/Attribute:attribute_separator'                    => '属性分隔符',
	'Class:SynchroLog'                                                         => '同步日志',
	'Class:SynchroLog/Attribute:sync_source_id'                         => '同步数据源',
	'Class:SynchroLog/Attribute:start_date'                             => '开始日期',
	'Class:SynchroLog/Attribute:end_date'                               => '结束日期',
	'Class:SynchroLog/Attribute:status'                                 => '状态',
	'Class:SynchroLog/Attribute:status/Value:completed'                 => '已完成',
	'Class:SynchroLog/Attribute:status/Value:error'                     => '错误',
	'Class:SynchroLog/Attribute:status/Value:running'                   => '运行中',
	'Class:SynchroLog/Attribute:stats_nb_replica_seen'                  => '已发现的副本数',
	'Class:SynchroLog/Attribute:stats_nb_replica_total'                 => '副本总数',
	'Class:SynchroLog/Attribute:stats_nb_obj_deleted'                   => '已删除对象数量',
	'Class:SynchroLog/Attribute:stats_nb_obj_deleted_errors'            => '删除时的错误数量',
	'Class:SynchroLog/Attribute:stats_nb_obj_obsoleted'                 => '已废弃对象数量',
	'Class:SynchroLog/Attribute:stats_nb_obj_obsoleted_errors'          => '废弃时的错误数量',
	'Class:SynchroLog/Attribute:stats_nb_obj_created'                   => '已创建对象数量',
	'Class:SynchroLog/Attribute:stats_nb_obj_created_errors'            => '创建时的错误数量',
	'Class:SynchroLog/Attribute:stats_nb_obj_updated'                   => '已更新对象数量',
	'Class:SynchroLog/Attribute:stats_nb_obj_updated_errors'            => '更新时的错误数量',
	'Class:SynchroLog/Attribute:stats_nb_replica_reconciled_errors'     => '副本匹配时的错误数',
	'Class:SynchroLog/Attribute:stats_nb_replica_disappeared_no_action' => '已消失的副本数量',
	'Class:SynchroLog/Attribute:stats_nb_obj_new_updated'               => '已更新的对象数量',
	'Class:SynchroLog/Attribute:stats_nb_obj_new_unchanged'             => '保持不变的对象数量',
	'Class:SynchroLog/Attribute:last_error'                             => '最近一次错误',
	'Class:SynchroLog/Attribute:traces'                                 => '执行跟踪信息',
	'Class:SynchroReplica'                                              => '同步副本',
	'Class:SynchroReplica/Attribute:sync_source_id'                     => '同步数据源',
	'Class:SynchroReplica/Attribute:dest_id'                            => '目标对象 (编号)',
	'Class:SynchroReplica/Attribute:dest_class'                         => '目标类型',
	'Class:SynchroReplica/Attribute:status_last_seen'                   => '最近发现时间',
	'Class:SynchroReplica/Attribute:status'                             => '状态',
	'Class:SynchroReplica/Attribute:status/Value:modified'              => '已修改',
	'Class:SynchroReplica/Attribute:status/Value:new'                   => '新建',
	'Class:SynchroReplica/Attribute:status/Value:obsolete'              => '废弃',
	'Class:SynchroReplica/Attribute:status/Value:orphan'                => '孤立',
	'Class:SynchroReplica/Attribute:status/Value:synchronized'          => '已同步',
	'Class:SynchroReplica/Attribute:status_dest_creator'                => '目标对象已创建?',
	'Class:SynchroReplica/Attribute:status_last_error'                  => '最新错误',
	'Class:SynchroReplica/Attribute:status_last_warning'                => '警告',
	'Class:SynchroReplica/Attribute:info_creation_date'                 => '创建日期',
	'Class:SynchroReplica/Attribute:info_last_modified'                 => '最后修改日期',
	'Class:appUserPreferences'                       => '用户偏好',
	'Class:appUserPreferences/Attribute:userid'      => '用户',
	'Class:appUserPreferences/Attribute:preferences' => '偏好设置',
	'Core:ExecProcess:Code1'                         => '命令错误或命令执行出错 (例如: 错误的脚本名称)',
	'Core:ExecProcess:Code255'                       => 'PHP 报错 (解析, 或运行时)',

	// Attribute Duration
	'Core:Duration_Seconds'                    => '%1$d秒',
	'Core:Duration_Minutes_Seconds'            => '%1$d分钟 %2$d秒',
	'Core:Duration_Hours_Minutes_Seconds'      => '%1$d小时 %2$d分钟 %3$d秒',
	'Core:Duration_Days_Hours_Minutes_Seconds' => '%1$s天 %2$d小时 %3$d分钟 %4$d秒',

	// Explain working time computing
	'Core:ExplainWTC:ElapsedTime'              => '已用时长 (储存为 "%1$s")',
	'Core:ExplainWTC:StopWatch-TimeSpent'      => '"%1$s" 已消耗时长',
	'Core:ExplainWTC:StopWatch-Deadline'       => '"%1$s" 时限进度 %2$d%%',

	// Bulk export
	'Core:BulkExport:MissingParameter_Param' => '缺少参数 "%1$s"',
	'Core:BulkExport:InvalidParameter_Query' => '参数 "query" 的值无效. 在查询薄中没有找到对应编号: "%1$s" 的记录.',
	'Core:BulkExport:ExportFormatPrompt' => '导出格式:',
	'Core:BulkExportOf_Class' => '%1$s 导出',
	'Core:BulkExport:ClickHereToDownload_FileName' => '点击这里下载 %1$s',
	'Core:BulkExport:ExportResult' => '导出结果:',
	'Core:BulkExport:RetrievingData' => '正在检索数据...',
	'Core:BulkExport:HTMLFormat' => '网页 (*.html)',
	'Core:BulkExport:CSVFormat' => 'CSV (*.csv)',
	'Core:BulkExport:XLSXFormat' => 'Excel 2007+ (*.xlsx)',
	'Core:BulkExport:PDFFormat' => 'PDF 文档 (*.pdf)',
	'Core:BulkExport:DragAndDropHelp' => '可拖动或删除列头进行排序. 正在预览 %1$s 行. 一共需要导出: %2$s 行.',
	'Core:BulkExport:EmptyPreview' => '请选择要导出的列',
	'Core:BulkExport:ColumnsOrder' => '列顺序',
	'Core:BulkExport:AvailableColumnsFrom_Class' => '%1$s 属性中支持的列',
	'Core:BulkExport:NoFieldSelected' => '请至少选择导出一列',
	'Core:BulkExport:CheckAll' => '全选',
	'Core:BulkExport:UncheckAll' => '全不选',
	'Core:BulkExport:ExportCancelledByUser' => '导出被用户取消',
	'Core:BulkExport:CSVOptions' => 'CSV 选项',
	'Core:BulkExport:CSVLocalization' => '本地化',
	'Core:BulkExport:PDFOptions' => 'PDF 选项',
	'Core:BulkExport:PDFPageFormat' => '页面格式',
	'Core:BulkExport:PDFPageSize' => '页面大小:',
	'Core:BulkExport:PageSize-A4' => 'A4',
	'Core:BulkExport:PageSize-A3' => 'A3',
	'Core:BulkExport:PageSize-Letter' => '信纸',
	'Core:BulkExport:PDFPageOrientation' => '页面方向:',
	'Core:BulkExport:PageOrientation-L' => '横向',
	'Core:BulkExport:PageOrientation-P' => '纵向',
	'Core:BulkExport:XMLFormat' => 'XML 文件 (*.xml)',
	'Core:BulkExport:XMLOptions' => 'XML 选项',
	'Core:BulkExport:SpreadsheetFormat' => 'HTML 表单(*.html)',
	'Core:BulkExport:SpreadsheetOptions' => '表单选项',
	'Core:BulkExport:OptionNoLocalize' => '不要本地化这些值 (举的例子)',
	'Core:BulkExport:OptionLinkSets' => '包含外链的对象',
	'Core:BulkExport:OptionFormattedText' => '保持文本格式',
	'Core:BulkExport:ScopeDefinition' => '定义要导出的对象',
	'Core:BulkExportLabelOQLExpression' => 'OQL 查询:',
	'Core:BulkExportLabelPhrasebookEntry' => '来自预定义查询:',
	'Core:BulkExportMessageEmptyOQL' => '请输入有效的预定义查询.',
	'Core:BulkExportMessageEmptyPhrasebookEntry' => '请选择有效的预定义查询.',
	'Core:BulkExportQueryPlaceholder' => '请在这里输入 OQL 查询...',
	'Core:BulkExportCanRunNonInteractive' => '点击这里运行非交互式导出.',
	'Core:BulkExportLegacyExport' => '点击这里进入旧版导出.',
	'Core:BulkExport:XLSXOptions' => 'Excel 选项',
	'Core:BulkExport:TextFormat' => '包含 HTML 的文本',
	'Core:BulkExport:DateTimeFormat' => '日期和时间格式',
	'Core:BulkExport:DateTimeFormatDefault_Example' => '默认格式 (%1$s), e.g. %2$s',
	'Core:BulkExport:DateTimeFormatCustom_Format' => '自定义格式: %1$s',
	'Core:BulkExport:PDF:PageNumber' => '第 %1$s 页',
	'Core:DateTime:Placeholder_d' => 'DD', // Day of the month: 2 digits (with leading zero)
	'Core:DateTime:Placeholder_j' => 'D', // Day of the month: 1 or 2 digits (without leading zero)
	'Core:DateTime:Placeholder_m' => 'MM', // Month on 2 digits i.e. 01-12
	'Core:DateTime:Placeholder_n' => 'M', // Month on 1 or 2 digits 1-12
	'Core:DateTime:Placeholder_Y' => 'YYYY', // Year on 4 digits
	'Core:DateTime:Placeholder_y' => 'YY', // Year on 2 digits
	'Core:DateTime:Placeholder_H' => 'hh', // Hour 00..23
	'Core:DateTime:Placeholder_h' => 'h', // Hour 01..12
	'Core:DateTime:Placeholder_G' => 'hh', // Hour 0..23
	'Core:DateTime:Placeholder_g' => 'h', // Hour 1..12
	'Core:DateTime:Placeholder_a' => 'am/pm', // am/pm (lowercase)
	'Core:DateTime:Placeholder_A' => 'AM/PM', // AM/PM (uppercase)
	'Core:DateTime:Placeholder_i' => 'mm', // minutes, 2 digits: 00..59
	'Core:DateTime:Placeholder_s' => 'ss', // seconds, 2 digits 00..59
	'Core:Validator:Default' => '格式错误',
	'Core:Validator:Mandatory' => '这里必填',
	'Core:Validator:MustBeInteger' => '必须是整数',
	'Core:Validator:MustSelectOne' => '请至少选择一项',
]);

//
// Class: TagSetFieldData
//
Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:TagSetFieldData' => '%1$s %2$s',
	'Class:TagSetFieldData+' => '',

	'Class:TagSetFieldData/Attribute:code' => '代码',
	'Class:TagSetFieldData/Attribute:code+' => '内部代码. 必须至少包含3个数字或字母',
	'Class:TagSetFieldData/Attribute:label' => '标签',
	'Class:TagSetFieldData/Attribute:label+' => '显示的标签',
	'Class:TagSetFieldData/Attribute:description' => '描述',
	'Class:TagSetFieldData/Attribute:description+' => '描述',
	'Class:TagSetFieldData/Attribute:finalclass' => '标签类型',
	'Class:TagSetFieldData/Attribute:obj_class' => '对象类型',
	'Class:TagSetFieldData/Attribute:obj_attcode' => '字段编码',

	'Core:TagSetFieldData:ErrorDeleteUsedTag' => '已使用的标签无法删除',
	'Core:TagSetFieldData:ErrorDuplicateTagCodeOrLabel' => '标签编码或名称必须唯一',
	'Core:TagSetFieldData:ErrorTagCodeSyntax' => '标签编码必须介于3到%1$d个字符, 以字母开头.',
	'Core:TagSetFieldData:ErrorTagCodeReservedWord' => '输入的标签编码为内部保留字',
	'Core:TagSetFieldData:ErrorTagLabelSyntax' => '标签名称不能包含 \'%1$s\' 或为空',
	'Core:TagSetFieldData:ErrorCodeUpdateNotAllowed' => '标签编码被使用时无法更改',
	'Core:TagSetFieldData:ErrorClassUpdateNotAllowed' => '标签 "对象类型" 不能更改',
	'Core:TagSetFieldData:ErrorAttCodeUpdateNotAllowed' => '标签 "属性编码" 不能更改',
	'Core:TagSetFieldData:WhereIsThisTagTab' => '标签使用率 (%1$d)',
	'Core:TagSetFieldData:NoEntryFound' => '此标签没有条目',
]);

//
// Class: DBProperty
//
Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:DBProperty' => '数据库属性',
	'Class:DBProperty+' => '',
	'Class:DBProperty/Attribute:name' => '数据库属性名称',
	'Class:DBProperty/Attribute:name+' => '',
	'Class:DBProperty/Attribute:description' => '描述',
	'Class:DBProperty/Attribute:description+' => '',
	'Class:DBProperty/Attribute:value' => '值',
	'Class:DBProperty/Attribute:value+' => '',
	'Class:DBProperty/Attribute:change_date' => '修改日期',
	'Class:DBProperty/Attribute:change_date+' => '',
	'Class:DBProperty/Attribute:change_comment' => '备注',
	'Class:DBProperty/Attribute:change_comment+' => '',
]);

//
// Class: BackgroundTask
//
Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:BackgroundTask' => '后台任务',
	'Class:BackgroundTask+' => '',
	'Class:BackgroundTask/Attribute:class_name' => '类型名称',
	'Class:BackgroundTask/Attribute:class_name+' => '',
	'Class:BackgroundTask/Attribute:first_run_date' => '首次运行时间',
	'Class:BackgroundTask/Attribute:first_run_date+' => '',
	'Class:BackgroundTask/Attribute:latest_run_date' => '最近运行时间',
	'Class:BackgroundTask/Attribute:latest_run_date+' => '',
	'Class:BackgroundTask/Attribute:next_run_date' => '下次运行时间',
	'Class:BackgroundTask/Attribute:next_run_date+' => '',
	'Class:BackgroundTask/Attribute:total_exec_count' => '总共执行的次数',
	'Class:BackgroundTask/Attribute:total_exec_count+' => '',
	'Class:BackgroundTask/Attribute:latest_run_duration' => '最近运行时长',
	'Class:BackgroundTask/Attribute:latest_run_duration+' => '',
	'Class:BackgroundTask/Attribute:min_run_duration' => '最少运行时长',
	'Class:BackgroundTask/Attribute:min_run_duration+' => '',
	'Class:BackgroundTask/Attribute:max_run_duration' => '最多运行时长',
	'Class:BackgroundTask/Attribute:max_run_duration+' => '',
	'Class:BackgroundTask/Attribute:average_run_duration' => '平均运行时长',
	'Class:BackgroundTask/Attribute:average_run_duration+' => '',
	'Class:BackgroundTask/Attribute:running' => '运行中',
	'Class:BackgroundTask/Attribute:running+' => '',
	'Class:BackgroundTask/Attribute:status' => '状态',
	'Class:BackgroundTask/Attribute:status+' => '',
]);

//
// Class: AsyncTask
//
Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:AsyncTask' => '异步任务',
	'Class:AsyncTask+' => '',
	'Class:AsyncTask/Attribute:created' => '已创建',
	'Class:AsyncTask/Attribute:created+' => '',
	'Class:AsyncTask/Attribute:started' => '已开始',
	'Class:AsyncTask/Attribute:started+' => '',
	'Class:AsyncTask/Attribute:planned' => '已计划',
	'Class:AsyncTask/Attribute:planned+' => '',
	'Class:AsyncTask/Attribute:event_id' => '事件',
	'Class:AsyncTask/Attribute:event_id+' => '',
	'Class:AsyncTask/Attribute:finalclass' => '类型',
	'Class:AsyncTask/Attribute:finalclass+' => '',
	'Class:AsyncTask/Attribute:status' => '状态',
	'Class:AsyncTask/Attribute:status+' => '',
	'Class:AsyncTask/Attribute:remaining_retries' => '剩余重试次数',
	'Class:AsyncTask/Attribute:remaining_retries+' => '',
	'Class:AsyncTask/Attribute:last_error_code' => '最新错误代码',
	'Class:AsyncTask/Attribute:last_error_code+' => '',
	'Class:AsyncTask/Attribute:last_error' => '最新错误',
	'Class:AsyncTask/Attribute:last_error+' => '',
	'Class:AsyncTask/Attribute:last_attempt' => '最近尝试',
	'Class:AsyncTask/Attribute:last_attempt+' => '',
	'Class:AsyncTask:InvalidConfig_Class_Keys' => '配置 "async_task_retries[%1$s]" 的格式无效. 应该为包含以下值的数组: %2$s',
	'Class:AsyncTask:InvalidConfig_Class_InvalidKey_Keys' => '配置 "async_task_retries[%1$s]" 的格式无效: 未知的值 "%2$s". 应该只包含以下值: %3$s',
]);

//
// Class: AbstractResource
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:AbstractResource' => '抽象资源',
	'Class:AbstractResource+' => '',
]);

//
// Class: ResourceAdminMenu
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:ResourceAdminMenu' => '资源管理菜单',
	'Class:ResourceAdminMenu+' => '',
]);

//
// Class: ResourceRunQueriesMenu
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:ResourceRunQueriesMenu' => '资源运行查询菜单',
	'Class:ResourceRunQueriesMenu+' => '',
]);

//
// Class: Action
//

Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'Class:ResourceSystemMenu' => '资源系统菜单',
	'Class:ResourceSystemMenu+' => '',
]);

// addion translation for zh_cn
Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'INTERNAL:JQuery-DatePicker:LangCode' => 'zh-CN',
]);
