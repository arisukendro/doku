package kendro.kpu.cilacap.doku.ui.screens

import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.automirrored.filled.ArrowBack
import androidx.compose.material.icons.filled.Add
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Modifier
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import kendro.kpu.cilacap.doku.DokuApplication
import kendro.kpu.cilacap.doku.data.remote.*
import kotlinx.coroutines.launch

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun CutiScreen(onBack: () -> Unit) {
    val app = LocalContext.current.applicationContext as DokuApplication
    val scope = rememberCoroutineScope()

    var tab by remember { mutableIntStateOf(0) }
    var cutiList by remember { mutableStateOf<List<CutiItem>>(emptyList()) }
    var approvalList by remember { mutableStateOf<List<CutiApprovalItem>>(emptyList()) }
    var jenisList by remember { mutableStateOf<List<CutiJenisItem>>(emptyList()) }
    var showForm by remember { mutableStateOf(false) }
    var loading by remember { mutableStateOf(true) }
    var feedback by remember { mutableStateOf<String?>(null) }

    fun load() {
        scope.launch {
            loading = true
            runCatching { cutiList = app.apiService.getCuti().data?.items ?: emptyList() }
            runCatching { approvalList = app.apiService.getCutiPersetujuan().data ?: emptyList() }
            runCatching { jenisList = app.apiService.getCutiJenis().data ?: emptyList() }
            loading = false
        }
    }

    LaunchedEffect(Unit) { load() }

    Scaffold(
        topBar = {
            TopAppBar(
                title = { Text("Cuti & Persetujuan") },
                navigationIcon = {
                    IconButton(onClick = onBack) {
                        Icon(Icons.AutoMirrored.Filled.ArrowBack, contentDescription = "Kembali")
                    }
                }
            )
        },
        floatingActionButton = {
            if (tab == 0) {
                FloatingActionButton(onClick = { showForm = true }) {
                    Icon(Icons.Default.Add, contentDescription = "Ajukan Cuti")
                }
            }
        }
    ) { padding ->
        Column(modifier = Modifier.fillMaxSize().padding(padding)) {
            TabRow(selectedTabIndex = tab) {
                Tab(selected = tab == 0, onClick = { tab = 0 }, text = { Text("Cuti Saya") })
                Tab(selected = tab == 1, onClick = { tab = 1 }, text = { Text("Persetujuan (${approvalList.size})") })
            }

            if (loading) LinearProgressIndicator(modifier = Modifier.fillMaxWidth())
            if (feedback != null) {
                Text(
                    feedback!!,
                    color = MaterialTheme.colorScheme.primary,
                    modifier = Modifier.padding(horizontal = 16.dp, vertical = 6.dp)
                )
            }

            if (tab == 0) {
                LazyColumn(contentPadding = PaddingValues(16.dp), verticalArrangement = Arrangement.spacedBy(10.dp)) {
                    items(cutiList) { item ->
                        Card(modifier = Modifier.fillMaxWidth()) {
                            Column(modifier = Modifier.padding(14.dp)) {
                                Text(item.jenisCuti ?: "Cuti", fontWeight = FontWeight.Bold)
                                Text("${item.tanggalMulai} s/d ${item.tanggalSelesai} (${item.lamaCuti} hari)")
                                Text("Status: ${item.status}", color = MaterialTheme.colorScheme.primary)
                                if (!item.alasanCuti.isNullOrBlank()) {
                                    Text(item.alasanCuti, style = MaterialTheme.typography.bodySmall)
                                }
                            }
                        }
                    }
                }
            } else {
                LazyColumn(contentPadding = PaddingValues(16.dp), verticalArrangement = Arrangement.spacedBy(10.dp)) {
                    items(approvalList) { appItem ->
                        Card(modifier = Modifier.fillMaxWidth()) {
                            Column(modifier = Modifier.padding(14.dp)) {
                                Text(appItem.namaPemohon ?: "Pegawai", fontWeight = FontWeight.Bold)
                                Text("${appItem.jenisCuti ?: "Cuti"}: ${appItem.tanggalMulai} - ${appItem.tanggalSelesai}")
                                if (!appItem.alasanCuti.isNullOrBlank()) {
                                    Text(appItem.alasanCuti, style = MaterialTheme.typography.bodySmall)
                                }
                                Spacer(modifier = Modifier.height(8.dp))
                                Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                                    Button(onClick = {
                                        scope.launch {
                                            val res = app.apiService.prosesCutiPersetujuan(
                                                appItem.id,
                                                CutiApprovalActionRequest("disetujui", "Disetujui via Android")
                                            )
                                            feedback = res.message
                                            load()
                                        }
                                    }) { Text("Setujui") }
                                    OutlinedButton(onClick = {
                                        scope.launch {
                                            val res = app.apiService.prosesCutiPersetujuan(
                                                appItem.id,
                                                CutiApprovalActionRequest("ditolak", "Ditolak via Android")
                                            )
                                            feedback = res.message
                                            load()
                                        }
                                    }) { Text("Tolak") }
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    if (showForm) {
        var selectedJenisId by remember { mutableIntStateOf(jenisList.firstOrNull()?.id ?: 1) }
        var tglMulai by remember { mutableStateOf("") }
        var tglSelesai by remember { mutableStateOf("") }
        var alasan by remember { mutableStateOf("") }
        var alamat by remember { mutableStateOf("") }
        var noHp by remember { mutableStateOf("") }

        AlertDialog(
            onDismissRequest = { showForm = false },
            title = { Text("Ajukan Cuti") },
            text = {
                Column(verticalArrangement = Arrangement.spacedBy(8.dp)) {
                    if (jenisList.isNotEmpty()) {
                        Text("Jenis: ${jenisList.find { it.id == selectedJenisId }?.nama ?: jenisList.first().nama}")
                    }
                    OutlinedTextField(value = tglMulai, onValueChange = { tglMulai = it }, label = { Text("Tgl Mulai (YYYY-MM-DD)") })
                    OutlinedTextField(value = tglSelesai, onValueChange = { tglSelesai = it }, label = { Text("Tgl Selesai (YYYY-MM-DD)") })
                    OutlinedTextField(value = alasan, onValueChange = { alasan = it }, label = { Text("Alasan Cuti") })
                    OutlinedTextField(value = alamat, onValueChange = { alamat = it }, label = { Text("Alamat Selama Cuti") })
                    OutlinedTextField(value = noHp, onValueChange = { noHp = it }, label = { Text("No. HP") })
                }
            },
            confirmButton = {
                Button(onClick = {
                    scope.launch {
                        runCatching {
                            val res = app.apiService.ajukanCuti(
                                CutiStoreRequest(selectedJenisId, tglMulai, tglSelesai, alasan, alamat, noHp)
                            )
                            feedback = res.message
                            showForm = false
                            load()
                        }.onFailure { feedback = it.localizedMessage }
                    }
                }) { Text("Kirim") }
            },
            dismissButton = {
                TextButton(onClick = { showForm = false }) { Text("Batal") }
            }
        )
    }
}
