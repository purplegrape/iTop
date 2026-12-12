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
	// Dictionary entries go here
	'Menu:iTopHub' => 'iTop Hub',
	'Menu:iTopHub:Register' => '进入 iTop Hub',
	'Menu:iTopHub:Register+' => '进入 iTop Hub 以更新您的 '.ITOP_APPLICATION_SHORT.' 实例',
	'Menu:iTopHub:Register:Description' => '<p>接入您的社区平台 iTop Hub!<br>查找所需的内容和信息, 通过个性化工具管理实例, 并安装更多扩展.<br><br>从本页连接到 iTop Hub 后, 本 '.ITOP_APPLICATION_SHORT.' 实例的信息会推送到 Hub.</p>',
	'Menu:iTopHub:MyExtensions' => '已安装的扩展',
	'Menu:iTopHub:MyExtensions+' => '查看本机已安装的扩展',
	'Menu:iTopHub:BrowseExtensions' => '从 iTop Hub 获取扩展',
	'Menu:iTopHub:BrowseExtensions+' => '去 iTop Hub 浏览更多的扩展',
	'Menu:iTopHub:BrowseExtensions:Description' => '<p>逛逛 iTop Hub 商店, 一站式找到各种精彩的 iTop 扩展!<br>找到合适的扩展, 用它定制并适配 '.ITOP_APPLICATION_SHORT.' 的流程.<br><br>从本页连接到 iTop Hub 后, 本 '.ITOP_APPLICATION_SHORT.' 实例的信息会推送到 Hub.</p>',
	'iTopHub:GoBtn' => '进入 iTop Hub',
	'iTopHub:CloseBtn' => '关闭',
	'iTopHub:GoBtn:Tooltip' => '跳转到 www.itophub.io',
	'iTopHub:OpenInNewWindow' => '从新窗口打开 iTop Hub',
	'iTopHub:AutoSubmit' => '不再询问. 下次自动进入 iTop Hub.',
	'UI:About:RemoteExtensionSource' => 'iTop Hub',
	'iTopHub:Explanation' => '点击这个按钮, 您将会被引导至 iTop Hub.',

	'iTopHub:BackupFreeDiskSpaceIn' => '%1$s 可用磁盘空间位于 %2$s.',
	'iTopHub:FailedToCheckFreeDiskSpace' => '检查可用磁盘空间失败.',
	'iTopHub:BackupOk' => '备份成功.',
	'iTopHub:BackupFailed' => '备份失败!',
	'iTopHub:Landing:Status' => '部署状态',
	'iTopHub:Landing:Install' => '扩展安装进行中...',
	'iTopHub:CompiledOK' => '编译成功.',
	'iTopHub:ConfigurationSafelyReverted' => '安装时发生报错!<br>'.ITOP_APPLICATION_SHORT.' 配置未被修改.',
	'iTopHub:FailAuthent' => '认证失败.',

	'iTopHub:InstalledExtensions' => '本机已安装的扩展',
	'iTopHub:ExtensionCategory:Manual' => '手动安装的扩展',
	'iTopHub:ExtensionCategory:Manual+' => '下列已安装的扩展是手动将文件放置到 %1$s 目录的:',
	'iTopHub:ExtensionCategory:Remote' => '从 iTop Hub 安装的扩展',
	'iTopHub:ExtensionCategory:Remote+' => '下列已安装的扩展是来自 iTop Hub:',
	'iTopHub:NoExtensionInThisCategory' => '尚未安装扩展',
	'iTopHub:NoExtensionInThisCategory+' => '浏览 iTop Hub, 去寻找符合您偏好的扩展吧.',
	'iTopHub:ExtensionNotInstalled' => '尚未安装',
	'iTopHub:GetMoreExtensions' => '从 iTop Hub 获取扩展...',

	'iTopHub:LandingWelcome' => '恭喜! 下列来自 iTop Hub 的扩展已被下载并安装到本机.',
	'iTopHub:GoBackToITopBtn' => '返回 '.ITOP_APPLICATION_SHORT,
	'iTopHub:Uncompressing' => '扩展解压中...',
	'iTopHub:InstallationWelcome' => '安装来自 iTop Hub 的扩展',
	'iTopHub:DBBackupLabel' => '实例备份',
	'iTopHub:DBBackupSentence' => '在升级之前,备份数据库和 '.ITOP_APPLICATION_SHORT.' 配置文件',
	'iTopHub:DeployBtn' => '部署 !',
	'iTopHub:DatabaseBackupProgress' => '实例备份...',

	'iTopHub:InstallationEffect:Install' => '版本: %1$s 将会被安装.',
	'iTopHub:InstallationEffect:NoChange' => '版本: %1$s 已安装. 保持不变.',
	'iTopHub:InstallationEffect:Upgrade' => '将从版本 %1$s <b>升级</b>到版本 %2$s.',
	'iTopHub:InstallationEffect:Downgrade' => '将从版本 %1$s <b>降级</b>到版本 %2$s.',
	'iTopHub:InstallationProgress:DatabaseBackup' => ITOP_APPLICATION_SHORT.' 实例备份...',
	'iTopHub:InstallationProgress:ExtensionsInstallation' => '安装扩展',
	'iTopHub:InstallationEffect:MissingDependencies' => '扩展无法安装, 因为未知的依赖.',
	'iTopHub:InstallationEffect:MissingDependencies_Details' => '此扩展依赖模块: %1$s',
	'iTopHub:InstallationProgress:InstallationSuccessful' => '安装成功!',

	'iTopHub:InstallationStatus:Installed_Version' => '%1$s 版本: %2$s.',
	'iTopHub:InstallationStatus:Installed' => '已安装',
	'iTopHub:InstallationStatus:Version_NotInstalled' => '版本 %1$s <b>未被</b> 安装.',
]);
