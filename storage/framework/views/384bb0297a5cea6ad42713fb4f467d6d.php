        <!-- Sidebar -->
        <div class="sidebar print:hidden">
            <!-- Main Sidebar -->
            <div class="main-sidebar">
                <div
                    class="flex h-full w-full flex-col items-center border-r border-slate-150 bg-white dark:border-navy-700 dark:bg-navy-800">
                    <!-- Application Logo -->
                    <div class="flex pt-4 justify-center">
    <img 
        src="<?php echo e(asset('assets/img/logo1.png')); ?>" 
        alt="Logo 1"
        class="w-14 h-14 rounded-full object-cover shadow-md" />
</div>
                    <div class="flex pt-4">
                        <a href="<?php echo e(route('admin.dashboards')); ?>">
                            
                            <img
                                class="size-10 transition-transform duration-500 ease-in-out hover:rotate-[360deg]"
                                src="/images/app-logo.svg"
                                alt="logo" />
                        </a>
                    </div>

                    <!-- Main Sections Links -->
                    <div
                        class="is-scrollbar-hidden flex grow flex-col space-y-4 overflow-y-auto pt-6">
                        <!-- Dashobards -->
                        <a
                            href="<?php echo e(route('admin.dashboards')); ?>"
                            class="flex size-11 items-center justify-center rounded-lg bg-primary/10 text-primary outline-none transition-colors duration-200 hover:bg-primary/20 focus:bg-primary/20 active:bg-primary/25 dark:bg-navy-600 dark:text-accent-light dark:hover:bg-navy-450 dark:focus:bg-navy-450 dark:active:bg-navy-450/90"
                            x-tooltip.placement.right="'Bảng thống kê'">
                            <svg
                                class="size-7"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24">
                                <path
                                    fill="currentColor"
                                    fill-opacity=".3"
                                    d="M5 14.059c0-1.01 0-1.514.222-1.945.221-.43.632-.724 1.453-1.31l4.163-2.974c.56-.4.842-.601 1.162-.601.32 0 .601.2 1.162.601l4.163 2.974c.821.586 1.232.88 1.453 1.31.222.43.222.935.222 1.945V19c0 .943 0 1.414-.293 1.707C18.414 21 17.943 21 17 21H7c-.943 0-1.414 0-1.707-.293C5 20.414 5 19.943 5 19v-4.94Z" />
                                <path
                                    fill="currentColor"
                                    d="M3 12.387c0 .267 0 .4.084.441.084.041.19-.04.4-.204l7.288-5.669c.59-.459.885-.688 1.228-.688.343 0 .638.23 1.228.688l7.288 5.669c.21.163.316.245.4.204.084-.04.084-.174.084-.441v-.409c0-.48 0-.72-.102-.928-.101-.208-.291-.355-.67-.65l-7-5.445c-.59-.459-.885-.688-1.228-.688-.343 0-.638.23-1.228.688l-7 5.445c-.379.295-.569.442-.67.65-.102.208-.102.448-.102.928v.409Z" />
                                <path
                                    fill="currentColor"
                                    d="M11.5 15.5h1A1.5 1.5 0 0 1 14 17v3.5h-4V17a1.5 1.5 0 0 1 1.5-1.5Z" />
                                <path
                                    fill="currentColor"
                                    d="M17.5 5h-1a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5Z" />
                            </svg>
                        </a>

                    </div>

                </div>
            </div>

            <!-- Sidebar Panel -->
            <div class="sidebar-panel">
                <div
                    class="flex h-full grow flex-col bg-white pl-[var(--main-sidebar-width)] dark:bg-navy-750">
                    <!-- Sidebar Panel Header -->
                    <div
                        class="flex h-18 w-full items-center justify-between pl-4 pr-1">
                        <p
                            class="text-base tracking-wider text-slate-800 dark:text-navy-100">
                            SOURCE HOUSE
                        </p>
                        <button
                            @click="$store.global.isSidebarExpanded = false"
                            class="btn size-7 rounded-full p-0 text-primary hover:bg-slate-300/20 focus:bg-slate-300/20 active:bg-slate-300/25 dark:text-accent-light/80 dark:hover:bg-navy-300/20 dark:focus:bg-navy-300/20 dark:active:bg-navy-300/25 xl:hidden">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="size-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                    </div>

                    <!-- Sidebar Panel Body -->
                    <div
                        x-data="{expandedItem:null}"
                        class="h-[calc(100%-4.5rem)] overflow-x-hidden pb-6"
                        x-init="$el._x_simplebar = new SimpleBar($el);">
                        <ul class="flex flex-1 flex-col px-4 font-inter">
                            <li>
                                <a
                                    x-data="navLink"
                                    href="<?php echo e(route('admin.dashboards')); ?>"
                                    :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                    class="flex py-2 text-xs+ tracking-wide outline-none transition-colors duration-300 ease-in-out">
                                    Trang chủ
                                </a>
                            </li>
                            <li>
                                <a
                                    x-data="navLink"
                                    href="<?php echo e(route('admin.setting')); ?>"
                                    :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                    class="flex py-2 text-xs+ tracking-wide outline-none transition-colors duration-300 ease-in-out">
                                    Cài đặt hệ thống
                                </a>
                            </li>
                            <li x-data="accordionItem('menu-item-12')"> 
                  <a
        :class="expanded ? 'text-slate-800 font-semibold dark:text-navy-50' : 'text-slate-600 dark:text-navy-200  hover:text-slate-800  dark:hover:text-navy-50'"
        @click="expanded = !expanded"
        class="flex items-center justify-between py-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out"
        href="javascript:void(0);">
        <span>Biến động số dư</span>
        <svg
            :class="expanded && 'rotate-90'"
            xmlns="http://www.w3.org/2000/svg"
            class="size-4 text-slate-400 transition-transform ease-in-out"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor">
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 5l7 7-7 7" />
        </svg>
    </a>
    <ul x-collapse x-show="expanded">
        <li>
            <a
                x-data="navLink"
                href="<?php echo e(route('admin.transaction.deposit')); ?>"
                :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                <div class="flex items-center space-x-2">
                    <div class="size-1.5 rounded-full border border-current opacity-40"></div>
                    <span>Tiền vào</span>
                </div>
            </a>
        </li>
        <li>
            <a
                x-data="navLink"
                href="<?php echo e(route('admin.transaction.withdraw')); ?>"
                :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                <div class="flex items-center space-x-2">
                    <div class="size-1.5 rounded-full border border-current opacity-40"></div>
                    <span>Tiền ra</span>
                </div>
            </a>
        </li>
    </ul>
</li>

                        </ul>
                        <div class="my-3 mx-4 h-px bg-slate-200 dark:bg-navy-500"></div>
                        <ul class="flex flex-1 flex-col px-4 font-inter">
                            <li x-data="accordionItem('menu-item-1')">
                                <a
                                    :class="expanded ? 'text-slate-800 font-semibold dark:text-navy-50' : 'text-slate-600 dark:text-navy-200  hover:text-slate-800  dark:hover:text-navy-50'"
                                    @click="expanded = !expanded"
                                    class="flex items-center justify-between py-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out"
                                    href="javascript:void(0);">
                                    <span>Tài khoản</span>
                                    <svg
                                        :class="expanded && 'rotate-90'"
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="size-4 text-slate-400 transition-transform ease-in-out"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                                <ul x-collapse x-show="expanded">
                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.account.member.list')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Thành viên</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.account.admin.list')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Quản trị viên</span>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>

                            <li x-data="accordionItem('menu-item-2')">
                                <a
                                    :class="expanded ? 'text-slate-800 font-semibold dark:text-navy-50' : 'text-slate-600 dark:text-navy-200  hover:text-slate-800  dark:hover:text-navy-50'"
                                    @click="expanded = !expanded"
                                    class="flex items-center justify-between py-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out"
                                    href="javascript:void(0);">
                                    <span>Ngân hàng</span>
                                    <svg
                                        :class="expanded && 'rotate-90'"
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="size-4 text-slate-400 transition-transform ease-in-out"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                                <ul x-collapse x-show="expanded">
                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.bank.list')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Danh sách</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.bank.add')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Thêm ngân hàng</span>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li x-data="accordionItem('menu-item-3')">
                                <a
                                    :class="expanded ? 'text-slate-800 font-semibold dark:text-navy-50' : 'text-slate-600 dark:text-navy-200  hover:text-slate-800  dark:hover:text-navy-50'"
                                    @click="expanded = !expanded"
                                    class="flex items-center justify-between py-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out"
                                    href="javascript:void(0);">
                                    <span>Yêu cầu rút tiền</span>
                                    <svg
                                        :class="expanded && 'rotate-90'"
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="size-4 text-slate-400 transition-transform ease-in-out"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                                <ul x-collapse x-show="expanded">

                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.withdraw.pending')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Chưa xử lý</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.withdraw.done')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Đã xử lý</span>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li x-data="accordionItem('menu-item-4')">
                                <a
                                    :class="expanded ? 'text-slate-800 font-semibold dark:text-navy-50' : 'text-slate-600 dark:text-navy-200  hover:text-slate-800  dark:hover:text-navy-50'"
                                    @click="expanded = !expanded"
                                    class="flex items-center justify-between py-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out"
                                    href="javascript:void(0);">
                                    <span>Yêu cầu hỗ trợ</span>
                                    <svg
                                        :class="expanded && 'rotate-90'"
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="size-4 text-slate-400 transition-transform ease-in-out"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                                <ul x-collapse x-show="expanded">

                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.ticket.pending')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Chưa xử lý</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.ticket.done')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Đã xử lý</span>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li x-data="accordionItem('menu-item-5')">
                                <a
                                    :class="expanded ? 'text-slate-800 font-semibold dark:text-navy-50' : 'text-slate-600 dark:text-navy-200  hover:text-slate-800  dark:hover:text-navy-50'"
                                    @click="expanded = !expanded"
                                    class="flex items-center justify-between py-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out"
                                    href="javascript:void(0);">
                                    <span>Tin tức</span>
                                    <svg
                                        :class="expanded && 'rotate-90'"
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="size-4 text-slate-400 transition-transform ease-in-out"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                                <ul x-collapse x-show="expanded">

                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.news.list')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Danh sách</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.news.add')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Đăng bài</span>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li x-data="accordionItem('menu-item-6')">
                                <a
                                    :class="expanded ? 'text-slate-800 font-semibold dark:text-navy-50' : 'text-slate-600 dark:text-navy-200  hover:text-slate-800  dark:hover:text-navy-50'"
                                    @click="expanded = !expanded"
                                    class="flex items-center justify-between py-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out"
                                    href="javascript:void(0);">
                                    <span>Mã giảm giá</span>
                                    <svg
                                        :class="expanded && 'rotate-90'"
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="size-4 text-slate-400 transition-transform ease-in-out"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                                <ul x-collapse x-show="expanded">

                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.voucher.list')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Danh sách</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.voucher.add')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Thêm mã giảm giá</span>
                                            </div>
                                        </a>
                                    </li>

                                </ul>
                            </li>

                            <li x-data="accordionItem('menu-item-7')">
                                <a
                                    :class="expanded ? 'text-slate-800 font-semibold dark:text-navy-50' : 'text-slate-600 dark:text-navy-200  hover:text-slate-800  dark:hover:text-navy-50'"
                                    @click="expanded = !expanded"
                                    class="flex items-center justify-between py-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out"
                                    href="javascript:void(0);">
                                    <span>Sản phẩm </span>
                                    <svg
                                        :class="expanded && 'rotate-90'"
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="size-4 text-slate-400 transition-transform ease-in-out"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                                <ul x-collapse x-show="expanded">
                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.product.all')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Tất cả</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.product.pending')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Chờ duyệt</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.product.done')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Đang bán</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.product.cancel')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Bị từ chối</span>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li x-data="accordionItem('menu-item-13')">
                                <a
                                    :class="expanded ? 'text-slate-800 font-semibold dark:text-navy-50' : 'text-slate-600 dark:text-navy-200  hover:text-slate-800  dark:hover:text-navy-50'"
                                    @click="expanded = !expanded"
                                    class="flex items-center justify-between py-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out"
                                    href="javascript:void(0);">
                                    <span>Danh mục</span>
                                    <svg
                                        :class="expanded && 'rotate-90'"
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="size-4 text-slate-400 transition-transform ease-in-out"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                                <ul x-collapse x-show="expanded">
                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.categories.index')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Ngôn ngữ </span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.types.index')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Loại danh mục</span>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li x-data="accordionItem('menu-item-8')">
                                <a
                                    :class="expanded ? 'text-slate-800 font-semibold dark:text-navy-50' : 'text-slate-600 dark:text-navy-200  hover:text-slate-800  dark:hover:text-navy-50'"
                                    @click="expanded = !expanded"
                                    class="flex items-center justify-between py-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out"
                                    href="javascript:void(0);">
                                    <span>Báo cáo</span>
                                    <svg
                                        :class="expanded && 'rotate-90'"
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="size-4 text-slate-400 transition-transform ease-in-out"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                                <ul x-collapse x-show="expanded">
                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.report.pending')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Chưa xử lý</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.report.done')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Đã xử lý</span>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
    <li x-data="accordionItem('menu-item-9')">
                                <a
                                    :class="expanded ? 'text-slate-800 font-semibold dark:text-navy-50' : 'text-slate-600 dark:text-navy-200  hover:text-slate-800  dark:hover:text-navy-50'"
                                    @click="expanded = !expanded"
                                    class="flex items-center justify-between py-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out"
                                    href="javascript:void(0);">
                                    <span>Thông báo</span>
                                    <svg
                                        :class="expanded && 'rotate-90'"
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="size-4 text-slate-400 transition-transform ease-in-out"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                                <ul x-collapse x-show="expanded">
                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.notify.list')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Danh sách</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a
                                            x-data="navLink"
                                            href="<?php echo e(route('admin.notify.add')); ?>"
                                            :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                            class="flex items-center justify-between p-2 text-xs+ tracking-wide outline-none transition-[color,padding-left] duration-300 ease-in-out hover:pl-4">
                                            <div class="flex items-center space-x-2">
                                                <div
                                                    class="size-1.5 rounded-full border border-current opacity-40"></div>
                                                <span>Thêm </span>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                        <div class="my-3 mx-4 h-px bg-slate-200 dark:bg-navy-500"></div>
                        <ul class="flex flex-1 flex-col px-4 font-inter">
                            <li>
                                <a
                                    x-data="navLink"
                                    href="http://127.0.0.1:8000/"
                                    :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                    class="flex py-2 text-xs+ tracking-wide outline-none transition-colors duration-300 ease-in-out">
                                    Trang chủ mua hàng
                                </a>
                            </li>
                            <li>
                                <a
                                    x-data="navLink"
                                    href="<?php echo e(route('logout')); ?>"
                                    :class="isActive ? 'font-medium text-primary dark:text-accent-light' : 'text-slate-600 hover:text-slate-900 dark:text-navy-200 dark:hover:text-navy-50'"
                                    class="flex py-2 text-xs+ tracking-wide outline-none transition-colors duration-300 ease-in-out">
                                    Đăng xuất
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>


<?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/admin/layouts/sidebar.blade.php ENDPATH**/ ?>