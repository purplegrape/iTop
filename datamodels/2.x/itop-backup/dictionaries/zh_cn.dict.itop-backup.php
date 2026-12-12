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

	'bkp-backup-running' => '备份正在运行, 请稍候...',
	'bkp-restore-running' => '还原正在运行, 请稍候...',

	'Menu:BackupStatus' => '备份',
	'bkp-status-title' => '备份',
	'bkp-status-checks' => '设置与检查',
	'bkp-mysqldump-ok' => '已找到 mysqldump : %1$s',
	'bkp-mysqldump-notfound' => 'mysqldump 找不到: %1$s - 请确认它安装在正确的路径, 或者调整 '.ITOP_APPLICATION_SHORT.' 配置文件的参数 mysql_bindir.',
	'bkp-mysqldump-issue' => 'mysqldump 无法运行 (retcode=%1$d): 请确认它安装在正确的路径, 或者调整 '.ITOP_APPLICATION_SHORT.' 配置文件的参数 mysql_bindir',
	'bkp-missing-dir' => '备份目录 <code>%1$s</code> 找不到',
	'bkp-free-disk-space' => '剩余空间 <b>%1$s</b> 位于 <code>%2$s</code>',
	'bkp-dir-not-writeable' => '%1$s 没有写入权限',
	'bkp-wrong-format-spec' => '当前备份文件名格式配置无效(%1$s). 将使用默认格式: %2$s',
	'bkp-name-sample' => '备份文件名称由数据库名、日期和时间构成. 示例: %1$s',
	'bkp-week-days' => '备份将在 <b>%1$s 的 %2$s</b> 执行',
	'bkp-retention' => '备份目录中最多保留 <b>%1$d</b> 个备份文件.',
	'bkp-next-to-delete' => '将在下一次备份执行时删除 (参见配置项 "retention_count")',
	'bkp-table-file' => '文件',
	'bkp-table-file+' => '仅扩展名为 .zip 的文件才会被识别为备份文件',
	'bkp-table-size' => '大小',
	'bkp-table-size+' => '',
	'bkp-table-actions' => '操作',
	'bkp-table-actions+' => '',
	'bkp-status-backups-auto' => '定时备份',
	'bkp-status-backups-manual' => '手动备份',
	'bkp-status-backups-none' => '尚未开始备份',
	'bkp-next-backup' => '下一次备份将于 <b>%1$s</b> (%2$s) %3$s 执行.',
	'bkp-next-backup-unknown' => '下一次备份 <b>暂无计划</b>.',
	'bkp-button-backup-now' => '立即备份!',
	'bkp-button-restore-now' => '还原!',
	'bkp-confirm-backup' => '请确认您需要立即执行备份.',
	'bkp-confirm-restore' => '请确认您要还原备份 %1$s.',
	'bkp-wait-backup' => '请等待备份完成...',
	'bkp-wait-restore' => '请等待还原完成...',
	'bkp-success-restore' => '还原成功.',
]);
