import flatpickr from 'flatpickr'
import 'flatpickr/dist/flatpickr.min.css'

// Export as default for Alpine component loading
export default function (config) {
    return {
        state: config.state,
        picker: null,

        init() {
            this.$nextTick(() => {
                if (!this.$refs.picker) return

                this.picker = flatpickr(this.$refs.picker, {
                    dateFormat: config.storageFormat,
                    altInput: true,
                    altFormat: config.displayFormat,
                    yearSelectorType: config.yearDropdown
                        ? 'dropdown'
                        : 'static',
                    monthSelectorType: config.monthDropdown
                        ? 'dropdown'
                        : 'static',
                    allowInput: true,
                    clickOpens: true,
                    defaultDate: this.state || undefined,
                    onChange: (selectedDates, dateStr) => {
                        this.state = dateStr
                    },
                })
            })
        },

        destroy() {
            if (this.picker) {
                this.picker.destroy()
                this.picker = null
            }
        },
    }
}
