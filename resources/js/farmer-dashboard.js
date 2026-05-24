/**
 * Farmer dashboard Alpine component.
 * Registered as Alpine.data to avoid broken inline x-data parsing (getters, @json in attributes).
 */
document.addEventListener('alpine:init', () => {
    Alpine.data('farmerConsole', (config = {}) => ({
        currentTab: 'production',
        selectedField: config.initialField || 'No Registered Lands',
        weatherUnit: 'C',
        selectedCropVisual: 'Corn Field',
        zoomLevel: 1.0,
        activeHotspot: null,
        viewMode: 'image',
        openMapSelect: false,

        init() {
            this.$watch('viewMode', (val) => {
                if (val === 'map') {
                    setTimeout(() => {
                        this.updateMap();
                    }, 150);
                }
            });
            this.$watch('selectedField', (val) => {
                this.updateMap();
                this.updateChart();
            });
            this.$watch('currentTab', (val) => {
                if (val === 'telemetry') {
                    setTimeout(() => {
                        this.updateMap();
                    }, 150);
                }
            });
            this.$watch('activeCrop', (val) => {
                this.updateChart();
            });

            // If initial load tab is telemetry and mode is map
            if (this.currentTab === 'telemetry' && this.viewMode === 'map') {
                setTimeout(() => {
                    this.updateMap();
                }, 200);
            }

            // Init task status chart on load
            setTimeout(() => {
                this.updateTaskChart();
            }, 300);
        },

        showNewTaskModal: false,
        showRegisterLandModal: false,
        showTelemetryModal: false,
        showHarvestModal: false,
        newTaskName: '',
        newTaskAssignee: 'Self',
        newTaskDate: '',
        newTaskStatus: 'pending',
        tasksList: config.tasks || [],
        taskFilter: 'all',
        isExporting: false,

        // Task details properties
        selectedTask: null,
        showTaskDetailsModal: false,
        savingTaskStatus: false,

        openMonth: false,
        selectedMonth: 'Nov, 2024',
        openCrop: false,
        activeCrop: 'All Crops',
        openCropSelect: false,
        openFilter: false,
        openFieldDrop: false,

        fieldsData: config.fieldsData || {},

        get currentField() {
            const data = this.fieldsData[this.selectedField];
            if (data) {
                return data;
            }
            const keys = Object.keys(this.fieldsData);
            return keys.length ? this.fieldsData[keys[0]] : this.emptyField();
        },

        emptyField() {
            return {
                plots: 0,
                crops: 0,
                area: 0,
                plants: '0',
                nVal: 0,
                nText: '0 ppm',
                pVal: 0,
                pText: '0 ppm',
                kVal: 0,
                kText: '0 ppm',
                performance: 0,
                perfHealth: 0,
                seriesData: [33, 33, 34],
                totalTons: '0 Tons',
                yieldCurve: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                yieldCurves: {},
                cropHarvests: {},
                totalRevenue: '0',
                alerts: [],
                plantingDate: 'N/A',
                pesticideUse: 'N/A',
                cropHealthText: 'N/A',
            };
        },

        selectField(fieldName) {
            this.selectedField = fieldName;
            const data = this.fieldsData[fieldName];
            if (!data) {
                return;
            }

            this.activeCrop = 'All Crops';

            if (window.halfDonutChartRef) {
                window.halfDonutChartRef.updateSeries(data.seriesData);
                window.halfDonutChartRef.updateOptions({
                    plotOptions: {
                        pie: {
                            donut: {
                                labels: {
                                    value: {
                                        formatter: () => data.totalTons,
                                    },
                                },
                            },
                        },
                    },
                });
            }
            this.updateChart();
            this.updateMap();
        },

        updateChart() {
            if (!window.yieldLineChartRef) return;
            const data = this.currentField;
            let chartData = [];

            if (this.activeCrop === 'All Crops') {
                chartData = data.yieldCurve || [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
            } else {
                chartData = (data.yieldCurves && data.yieldCurves[this.activeCrop]) || [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
            }

            window.yieldLineChartRef.updateSeries([{
                name: 'Yield Tons',
                data: chartData
            }]);
        },

        updateMap() {
            if (this.viewMode === 'map' && typeof window.initSatMap === 'function') {
                const lat = this.currentField.latitude;
                const lng = this.currentField.longitude;
                window.initSatMap(lat, lng);
            }
        },

        triggerExport() {
            this.isExporting = true;
            setTimeout(() => {
                this.isExporting = false;
                window.print();
            }, 1200);
        },

        addNewTask() {
            if (!this.newTaskName) {
                return;
            }
            this.tasksList.unshift({
                name: this.newTaskName,
                assignee: this.newTaskAssignee,
                date: this.newTaskDate || new Date().toISOString().split('T')[0],
                status: this.newTaskStatus,
                description: '',
            });
            this.newTaskName = '';
            this.showNewTaskModal = false;
            this.updateTaskChart();
        },

        openTaskDetails(task) {
            this.selectedTask = { ...task };
            this.showTaskDetailsModal = true;
        },

        async updateTaskStatus(newStatus) {
            if (!this.selectedTask) return;
            this.savingTaskStatus = true;
            try {
                const response = await fetch(`/farmer/tasks/${this.selectedTask.id}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': window.csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ status: newStatus })
                });
                const result = await response.json();
                if (result.success) {
                    // Update task in local tasksList
                    const idx = this.tasksList.findIndex(t => t.id === this.selectedTask.id);
                    if (idx !== -1) {
                        this.tasksList[idx].status = newStatus;
                    }
                    this.selectedTask.status = newStatus;
                    this.updateTaskChart();
                } else {
                    alert('Failed to update task status.');
                }
            } catch (err) {
                console.error(err);
                alert('An error occurred while updating task status.');
            } finally {
                this.savingTaskStatus = false;
                this.showTaskDetailsModal = false;
            }
        },

        updateTaskChart() {
            if (!window.taskStatusChartRef) return;
            let pending = 0;
            let approved = 0;
            let cancelled = 0;

            this.tasksList.forEach(t => {
                if (t.status === 'pending') pending++;
                else if (t.status === 'approved') approved++;
                else if (t.status === 'cancelled') cancelled++;
            });

            window.taskStatusChartRef.updateSeries([pending, approved, cancelled]);
        },

        openRegisterLand() {
            this.showRegisterLandModal = true;
            setTimeout(() => {
                if (typeof window.initRegisterMap === 'function') {
                    window.initRegisterMap();
                }
            }, 200);
        },
    }));
});
