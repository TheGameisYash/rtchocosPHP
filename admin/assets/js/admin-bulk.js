/* admin/assets/js/admin-bulk.js - Shared bulk-selection controller for admin tables */
(function (global) {
    'use strict';

    function createAdminBulkController(config) {
        const checkboxSelector = config.checkboxSelector;
        const onlyVisible = Boolean(config.onlyVisible);
        const barId = config.barId || 'bulkActionsBar';
        const activeClass = config.activeClass || 'show';
        const countId = config.countId || 'bulkSelectedCount';
        const selectAllId = config.selectAllId || 'selectAllCheckbox';
        const idsContainerId = config.idsContainerId || 'bulkIdsContainer';
        const inputName = config.inputName;
        const actionFieldId = config.actionFieldId || 'bulkActionField';
        const formId = config.formId || 'bulkForm';
        const requireNonEmptyOnSubmit = Boolean(config.requireNonEmptyOnSubmit);
        const getConfirmMessage = typeof config.getConfirmMessage === 'function' ? config.getConfirmMessage : null;

        function getEligibleBoxes(checkedOnly) {
            const list = Array.from(document.querySelectorAll(checkboxSelector + (checkedOnly ? ':checked' : '')));
            return onlyVisible ? list.filter(function (c) { return c.offsetParent !== null; }) : list;
        }

        function updateSelection() {
            const checked = getEligibleBoxes(true);
            const bar = document.getElementById(barId);
            const countSpan = document.getElementById(countId);
            if (countSpan) countSpan.textContent = checked.length;
            if (bar) bar.classList.toggle(activeClass, checked.length > 0);
        }

        function resetSelections() {
            document.querySelectorAll(checkboxSelector).forEach(function (c) { c.checked = false; });
            const selectAll = document.getElementById(selectAllId);
            if (selectAll) selectAll.checked = false;
            updateSelection();
        }

        function toggleSelectAll(triggerEl) {
            const selectAll = triggerEl || document.getElementById(selectAllId);
            const checked = selectAll ? Boolean(selectAll.checked) : false;
            getEligibleBoxes(false).forEach(function (c) { c.checked = checked; });
            updateSelection();
        }

        function submitBulk(action) {
            const checkedBoxes = getEligibleBoxes(true);
            if (requireNonEmptyOnSubmit && checkedBoxes.length === 0) return;

            if (getConfirmMessage) {
                const msg = getConfirmMessage(action, checkedBoxes.length);
                if (msg && !global.confirm(msg)) return;
            }

            const container = document.getElementById(idsContainerId);
            if (container) {
                container.innerHTML = '';
                checkedBoxes.forEach(function (box) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = inputName;
                    input.value = box.value;
                    container.appendChild(input);
                });
            }

            const actionField = document.getElementById(actionFieldId);
            if (actionField) actionField.value = action;
            const form = document.getElementById(formId);
            if (form) form.submit();
        }

        return {
            updateSelection: updateSelection,
            resetSelections: resetSelections,
            toggleSelectAll: toggleSelectAll,
            submitBulk: submitBulk
        };
    }

    global.initAdminBulkActions = function (config) {
        const ctrl = createAdminBulkController(config);
        global.resetSelections = ctrl.resetSelections;
        global.clearBulkSelection = ctrl.resetSelections;
        global.toggleSelectAll = ctrl.toggleSelectAll;
        global.toggleSelectAllOrders = ctrl.toggleSelectAll;
        global.updateBulkSelection = ctrl.updateSelection;
        global.updateBulkBar = ctrl.updateSelection;
        global.updateBulkOrderBar = ctrl.updateSelection;
        global.submitBulk = ctrl.submitBulk;
        global.submitBulkOrder = ctrl.submitBulk;
        return ctrl;
    };
})(window);
