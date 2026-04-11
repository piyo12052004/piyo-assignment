document.addEventListener('alpine:init', () => {
    Alpine.data('exportSupplier', (supplierId) => ({
        loading: false,

        async exportData() {
            this.loading = true

            try {
                const response = await fetch(`/suppliers/${supplierId}/export`)

                if (!response.ok) {
                    alert('Export gagal')
                    return
                }

                const data = await response.json()

                // convert ke file JSON
                const blob = new Blob(
                    [JSON.stringify(data.data, null, 2)],
                    { type: 'application/json' }
                )

                const url = window.URL.createObjectURL(blob)

                const a = document.createElement('a')
                a.href = url
                a.download = `supplier-${data.nama_suplayers}.json`

                document.body.appendChild(a)
                a.click()

                a.remove()
                window.URL.revokeObjectURL(url)

            } catch (error) {
                console.error(error)
                alert('Terjadi kesalahan saat export')

            } finally {
                this.loading = false
            }
        }
    }))

    Alpine.data('exportAllSuppliers', () => ({
        loading: false,

        async exportData() {
            this.loading = true

            try {
                const response = await fetch('/suppliers/all/export')
                if (!response.ok) {
                    alert('Export gagal')
                    return
                }

                const result = await response.json()

                // 📦 bikin file JSON
                const blob = new Blob(
                    [JSON.stringify(result.data, null, 2)],
                    { type: 'application/json' }
                )

                const url = window.URL.createObjectURL(blob)

                const a = document.createElement('a')
                a.href = url
                a.download = `suppliers-export.json`

                document.body.appendChild(a)
                a.click()

                a.remove()
                window.URL.revokeObjectURL(url)

            } catch (error) {
                console.error(error)
                alert('Terjadi kesalahan saat export')
            } finally {
                this.loading = false
            }
        }
    }))




    Alpine.data('importHandler', () => ({
        loading: false,
        analyzing: false,

        file: null,
        analysisResult: null,
        selectedKey: null,
        currentLayup: null,
        actionType: 'overwrite',
        sendAction: null,

        // =========================
        // INIT (DEBUG)
        // =========================
        init() {
            // console.log('🔥 importHandler INIT OK')
        },

        // =========================
        // 📁 HANDLE FILE
        // =========================
        handleFile(event) {
            this.file = event.target.files[0]

            console.log('📁 FILE SELECTED:', this.file)

            if (!this.file) return

            console.log('📄 Name:', this.file.name)
            console.log('📦 Size:', this.file.size)
        },

        // =========================
        // 🔍 ANALYZE FILE
        // =========================
        async analyzeFile(idSuplayers) {
            console.log('🔥 analyzeFile clicked')

            if (!this.file) {
                alert("Please select a file first")
                return
            }

            const formData = new FormData()
            formData.append('id_suplayers', idSuplayers)
            formData.append('file', this.file)
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content)

            this.analyzing = true
            this.analysisResult = null

            try {
                const response = await fetch('/layups/import/analyze', {
                    method: 'POST',
                    body: formData,
                })

                const result = await response.json()

                console.log('📊 ANALYZE RESULT:', result)

                this.analysisResult = result

                const firstKey = Object.keys(result.data)[0]

                if (firstKey) {
                    this.selectedKey = firstKey
                    this.currentLayup = result.data[firstKey]
                }


            } catch (error) {
                console.error(error)
                alert('Analyze failed')

            } finally {
                this.analyzing = false
            }
        },

        // =========================
        // 📥 IMPORT EXECUTE
        // =========================
        async uploadFile() {
            console.log('🔥 uploadFile clicked')

            if (!this.file) {
                alert("Please select a file first")
                return
            }

            const formData = new FormData()
            formData.append('file', this.file)
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content)

            this.loading = true

            try {
                const response = await fetch('/layups/import', {
                    method: 'POST',
                    body: formData
                })

                const result = await response.json()

                console.log('📦 IMPORT RESULT:', result)

                if (result.status === 'success') {
                    window.location.href = window.location.href + '?success=1'
                } else {
                    window.location.href = window.location.href + '?error=1'
                }

            } catch (error) {
                console.error('❌ ERROR:', error)
                window.location.href = window.location.href + '?error=1'

            } finally {
                this.loading = false
            }
        },
        selectLayup(key) {
            this.selectedKey = key
            this.currentLayup = this.analysisResult.data[key]
        },

        clearAnalysis() {
            console.log('🧹 CLEAR DATA')

            this.file = null
            this.analysisResult = null
            this.selectedKey = null
            this.currentLayup = null

            this.loading = false
            this.analyzing = false

            // reset input file di DOM (IMPORTANT)
            const input = document.querySelector('input[type="file"]')
            if (input) input.value = null
        },

        // 🔥 LABEL BUTTON
        getActionLabel() {
            switch (this.actionType) {
                case 'overwrite': return 'Overwrite Existing'
                case 'skip': return 'Skip Conflict'
                case 'duplicate': return 'Duplicate Layup'
                case 'reject': return 'Reject Import'
                default: return ''
            }
        },

        submitAction() {
            if (!this.currentLayup) {
                alert('No layup selected')
                return
            }

            const payload = {
                action: this.actionType,
                layup: this.currentLayup
            }

            if (payload.action == "overwrite") {
                this.fetchOverwrite(payload)
            }
            else if (payload.action == "skip") {
                this.fetchSkip(payload)
            }
            else if (payload.action == "duplicate") {
                console.log('hello "duplicate"');
            }
            else if (payload.action == "reject") {
                console.log('hello "reject"');
            }

            // // 🔥 kalau mau kirim ke backend
            // this.sendAction(payload)
            // console.log('sendAction',this.sendAction);
        },

        fetchOverwrite(payload) {
            if (!this.analysisResult?.data) return
            const targetToken = payload.layup.token

            Object.keys(this.analysisResult.data).forEach(key => {
                const item = this.analysisResult.data[key]
                // console.log('this.analysisResult',this.analysisResult);
                if (item.token === targetToken) {

                    let kirim_data = []

                    item.analysis.forEach(row => {
                        console.log('rowrow', row);
                        let data = {}
                        if (!row.table && row.file) {
                            data = {
                                layup_id: null,
                                layup_name: item.layup,
                                data: row.file,
                                status_file: true,
                                type: 'insert',
                                id_suplayers: this.analysisResult.id_suplayers
                            }
                        }
                        else if (row.table && !row.file) {
                            data = {
                                layup_id: row.table.id_layup,
                                layup_name: null,
                                data: null,
                                status_file: false,
                                type: 'update',
                                id_suplayers: this.analysisResult.id_suplayers
                            }
                        }
                        else if (row.table && row.file) {
                            data = {
                                layup_id: row.table.id_layup,
                                layup_name: item.layup,
                                data: row.file,
                                status_file: true,
                                type: 'update',
                                id_suplayers: this.analysisResult.id_suplayers
                            }
                        }

                        kirim_data.push(data)
                    })
                    const updated = {
                        ...item,
                        status_data: 'update',
                        status_button: 'disabled',
                        kirim_data: kirim_data,
                        ket: payload.action
                    }
                    this.analysisResult.data[key] = updated
                    this.currentLayup = updated

                    console.log('✅ UPDATED:', this.analysisResult.data[key])
                }
            })
        },

        fetchSkip(payload) {
            if (!this.analysisResult?.data) return
            const targetToken = payload.layup.token

            Object.keys(this.analysisResult.data).forEach(key => {
                const item = this.analysisResult.data[key]
                // console.log('this.analysisResult',this.analysisResult);
                if (item.token === targetToken) {

                    let kirim_data = []

                    item.analysis.forEach(row => {
                        console.log('rowrow', row);
                        let data = {}
                        if (!row.table && row.file) {
                            data = {
                                layup_id: null,
                                layup_name: item.layup,
                                data: row.file,
                                status_file: true,
                                type: 'insert',
                                id_suplayers: this.analysisResult.id_suplayers
                            }
                        }
                        else if (row.table && !row.file) {
                            data = {
                                layup_id: row.table.id_layup,
                                layup_name: null,
                                data: null,
                                status_file: false,
                                type: 'update',
                                id_suplayers: this.analysisResult.id_suplayers
                            }
                        }
                        else if (row.table && row.file) {
                            data = {
                                layup_id: row.table.id_layup,
                                layup_name: item.layup,
                                data: row.file,
                                status_file: true,
                                type: 'update',
                                id_suplayers: this.analysisResult.id_suplayers
                            }
                        }

                        kirim_data.push(data)
                    })
                    const updated = {
                        ...item,
                        status_data: 'update',
                        status_button: 'disabled',
                        kirim_data: kirim_data,
                        ket: payload.action
                    }
                    this.analysisResult.data[key] = updated
                    this.currentLayup = updated

                    console.log('✅ UPDATED:', this.analysisResult.data[key])
                }
            })
        },

        submitActionSimapan(payload) {
            if (payload.ket == "overwrite") {
                const response = fetch('/layups/overwrite', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(payload)
                })

                const token = payload.token

                Object.keys(this.analysisResult.data).forEach(key => {
                    const item = this.analysisResult.data[key]

                    if (item.token === token) {

                        this.analysisResult.data[key] = {
                            ...item,
                            status_save: 'done'
                        }

                        // kalau lagi dibuka, update juga currentLayup
                        if (this.currentLayup?.token === token) {
                            this.currentLayup = this.analysisResult.data[key]
                        }
                    }
                })
            }
            else if (payload.ket == "skip") {
                const token = payload.token

                Object.keys(this.analysisResult.data).forEach(key => {
                    const item = this.analysisResult.data[key]

                    if (item.token === token) {

                        this.analysisResult.data[key] = {
                            ...item,
                            status_save: 'done'
                        }

                        // kalau lagi dibuka, update juga currentLayup
                        if (this.currentLayup?.token === token) {
                            this.currentLayup = this.analysisResult.data[key]
                        }
                    }
                })
            }
            else if (payload.ket == "duplicate") {
                console.log('function belum dibuat')
            }
            else if (payload.ket == "reject") {
                console.log('function belum dibuat')
            } else {
                console.log('function belum dibuat')
            }
        }

    }))



})