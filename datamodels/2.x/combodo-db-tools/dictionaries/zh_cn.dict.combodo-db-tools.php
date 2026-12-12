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

// Database inconsistencies
Dict::Add('ZH CN', 'Chinese', '简体中文', [
	// Dictionary entries go here
	'Menu:DBToolsMenu' => '数据库完整性',
	'DBTools:Class' => '对象类',
	'DBTools:Title' => '数据库完整性检查',
	'DBTools:ErrorsFound' => '发现报错',
	'DBTools:Indication' => '重要提示: 修复数据库报错后, 可能会出现新的不一致, 您必须重新运行一次分析.',
	'DBTools:Disclaimer' => '免责申明: 在应用修复之前, 应先备份数据库',
	'DBTools:Error' => '报错',
	'DBTools:Count' => '个数',
	'DBTools:SQLquery' => 'SQL 查询',
	'DBTools:FixitSQLquery' => '用于修复问题的 SQL 查询(说明)',
	'DBTools:SQLresult' => 'SQL 结果',
	'DBTools:NoError' => '数据库 OK',
	'DBTools:HideIds' => '报错列表',
	'DBTools:ShowIds' => '详细视图',
	'DBTools:ShowReport' => '报告',
	'DBTools:IntegrityCheck' => '完整性检查',
	'DBTools:FetchCheck' => '提取并校验 (耗时长)',
	'DBTools:SelectAnalysisType' => '请选择分析类型',

	'DBTools:Analyze' => '分析',
	'DBTools:Details' => '显示详情',
	'DBTools:ShowAll' => '显示报错',

	'DBTools:Inconsistencies' => '数据库不一致',
	'DBTools:DetailedErrorTitle' => '在 %1$s 中有 %2$s 个报错: %3$s',
	'DBTools:DetailedErrorLimit' => '列表中仅显示 %1$s 个报错',

	'DBAnalyzer-Integrity-OrphanRecord' => '表 `%1$s` 中存在孤儿记录, 其在表 `%2$s` 中应该有对应项',
	'DBAnalyzer-Integrity-InvalidExtKey' => '无效的外键 %1$s (列: `%2$s.%3$s`)',
	'DBAnalyzer-Integrity-MissingExtKey' => '外键缺失 %1$s (列: `%2$s.%3$s`)',
	'DBAnalyzer-Integrity-InvalidValue' => '无效的值 %1$s (列: `%2$s.%3$s`)',
	'DBAnalyzer-Integrity-UsersWithoutProfile' => '部分用户账号没有绑定角色',
	'DBAnalyzer-Integrity-HKInvalid' => '层级链 `%1$s` 已损坏',
	'DBAnalyzer-Fetch-Count-Error' => '表 `%1$s` 读取计数异常, 已读取 %2$d 条记录, 共 %3$d 条',
	'DBAnalyzer-Integrity-FinalClass' => '字段 `%2$s`.`%1$s` 必须是相同的值, 而不是 `%3$s`.`%1$s`',
	'DBAnalyzer-Integrity-RootFinalClass' => '字段 `%2$s`.`%1$s` 必须包含一个有效的对象类',
]);

// Database Info
Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'DBTools:DatabaseInfo' => '数据库信息',
	'DBTools:Base' => '基本信息',
	'DBTools:Size' => '大小',
]);

// Lost attachments
Dict::Add('ZH CN', 'Chinese', '简体中文', [
	'DBTools:LostAttachments' => '附件缺失',
	'DBTools:LostAttachments:Disclaimer' => '您可在此检索数据库中的丢失或位置异常附件. 请注意, 本工具并非数据恢复工具,无法找回已删除的数据.',

	'DBTools:LostAttachments:Button:Analyze' => '分析',
	'DBTools:LostAttachments:Button:Restore' => '还原',
	'DBTools:LostAttachments:Button:Restore:Confirm' => '此操作无法回退, 请确认是否继续还原.',
	'DBTools:LostAttachments:Button:Busy' => '请稍候...',

	'DBTools:LostAttachments:Step:Analyze' => '首先, 通过分析数据库来搜索丢失或误挪动的附件.',

	'DBTools:LostAttachments:Step:AnalyzeResults' => '分析结果:',
	'DBTools:LostAttachments:Step:AnalyzeResults:None' => '很好! 所有附件都位置正常.',
	'DBTools:LostAttachments:Step:AnalyzeResults:Some' => '发现 %1$d 个附件位置异常. 请查看下方列表,并选择要迁移的附件.',
	'DBTools:LostAttachments:Step:AnalyzeResults:Item:Filename' => '文件名',
	'DBTools:LostAttachments:Step:AnalyzeResults:Item:CurrentLocation' => '当前位置',
	'DBTools:LostAttachments:Step:AnalyzeResults:Item:TargetLocation' => '迁移到...',

	'DBTools:LostAttachments:Step:RestoreResults' => '还原结果:',
	'DBTools:LostAttachments:Step:RestoreResults:Results' => '%1$d/%2$d 的附件被还原.',

	'DBTools:LostAttachments:StoredAsInlineImage' => '存储为内嵌图片',
	'DBTools:LostAttachments:History' => '附件 "%1$s" 已使用数据库工具还原',
]);
