package kendro.kpu.cilacap.doku.ui.screens

import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.automirrored.filled.ArrowBack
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
fun SuratScreen(
    initialSuratId: Int? = null,
    onBack: () -> Unit
) {
    val app = LocalContext.current.applicationContext as DokuApplication
    val scope = rememberCoroutineScope()

    var tab by remember { mutableIntStateOf(0) }
    var disposisiList by remember { mutableStateOf<List<DisposisiItem>>(emptyList()) }
    var suratList by remember { mutableStateOf<List<SuratMasukItem>>(emptyList()) }
    var selectedSuratDetail by remember { mutableStateOf<SuratDetailData?>(null) }
    var tujuanList by remember { mutableStateOf<List<DisposisiTujuanItem>>(emptyList()) }
    var showDisposisiDialog by remember { mutableStateOf(false) }
    var loading by remember { mutableStateOf(true) }
    var feedback by remember { mutableStateOf<String?>(null) }

    fun load() {
        scope.launch {
            loading = true
            runCatching { disposisiList = app.apiService.getDisposisi().data ?: emptyList() }
            runCatching { suratList = app.apiService.getSuratMasuk().data ?: emptyList() }
            runCatching { tujuanList = app.apiService.getDisposisiTujuan().data ?: emptyList() }
            if (initialSuratId != null && selectedSuratDetail == null) {
                runCatching { selectedSuratDetail = app.apiService.getSuratDetail(initialSuratId).data }
            }
            loading = false
        }
    }

    LaunchedEffect(Unit) { load() }

    Scaffold(
        topBar = {
            TopAppBar(
                title = { Text(selectedSuratDetail?.surat?.perihal ?: "Surat Masuk & Disposisi") },
                navigationIcon = {
                    IconButton(onClick = {
                        if (selectedSuratDetail != null) selectedSuratDetail = null else onBack()
                    }) {
                        Icon(Icons.AutoMirrored.Filled.ArrowBack, contentDescription = "Kembali")
                    }
                }
            )
        }
    ) { padding ->
        Column(modifier = Modifier.fillMaxSize().padding(padding)) {
            if (loading) LinearProgressIndicator(modifier = Modifier.fillMaxWidth())
            if (feedback != null) {
                Text(feedback!!, color = MaterialTheme.colorScheme.primary, modifier = Modifier.padding(12.dp))
            }

            val detail = selectedSuratDetail
            if (detail != null) {
                Column(modifier = Modifier.padding(16.dp), verticalArrangement = Arrangement.spacedBy(8.dp)) {
                    Text("No. Surat: ${detail.surat.nomorSurat ?: "-"}", fontWeight = FontWeight.Bold)
                    Text("Pengirim: ${detail.surat.pengirim ?: "-"}")
                    Text("Perihal: ${detail.surat.perihal ?: "-"}")
                    Text("Diterima: ${detail.surat.tanggalDiterima ?: "-"}")
                    Spacer(modifier = Modifier.height(6.dp))
                    if (tujuanList.isNotEmpty()) {
                        Button(onClick = { showDisposisiDialog = true }) {
                            Text("Teruskan Disposisi")
                        }
                    }
                    Spacer(modifier = Modifier.height(8.dp))
                    Text("Riwayat Disposisi:", fontWeight = FontWeight.Bold)
                    LazyColumn(verticalArrangement = Arrangement.spacedBy(8.dp)) {
                        items(detail.disposisi) { d ->
                            Card(modifier = Modifier.fillMaxWidth()) {
                                Column(modifier = Modifier.padding(12.dp)) {
                                    Text("${d.dariNama ?: "-"} -> ${d.keNama ?: "-"}", fontWeight = FontWeight.SemiBold)
                                    Text(d.catatan ?: "", style = MaterialTheme.typography.bodySmall)
                                    Text(d.createdAt ?: "", style = MaterialTheme.typography.labelSmall)
                                }
                            }
                        }
                    }
                }
            } else {
                TabRow(selectedTabIndex = tab) {
                    Tab(selected = tab == 0, onClick = { tab = 0 }, text = { Text("Disposisi Masuk") })
                    Tab(selected = tab == 1, onClick = { tab = 1 }, text = { Text("Surat Masuk") })
                }

                if (tab == 0) {
                    LazyColumn(contentPadding = PaddingValues(16.dp), verticalArrangement = Arrangement.spacedBy(10.dp)) {
                        items(disposisiList) { d ->
                            Card(
                                modifier = Modifier.fillMaxWidth().clickable {
                                    scope.launch {
                                        runCatching { selectedSuratDetail = app.apiService.getSuratDetail(d.suratMasukId).data }
                                    }
                                }
                            ) {
                                Column(modifier = Modifier.padding(14.dp)) {
                                    Text(d.perihal ?: "Disposisi Surat", fontWeight = FontWeight.Bold)
                                    Text("Dari: ${d.dariNama ?: "-"}", style = MaterialTheme.typography.bodySmall)
                                    Text("Catatan: ${d.catatan ?: "-"}", style = MaterialTheme.typography.bodySmall)
                                }
                            }
                        }
                    }
                } else {
                    LazyColumn(contentPadding = PaddingValues(16.dp), verticalArrangement = Arrangement.spacedBy(10.dp)) {
                        items(suratList) { s ->
                            Card(
                                modifier = Modifier.fillMaxWidth().clickable {
                                    scope.launch {
                                        runCatching { selectedSuratDetail = app.apiService.getSuratDetail(s.id).data }
                                    }
                                }
                            ) {
                                Column(modifier = Modifier.padding(14.dp)) {
                                    Text(s.perihal ?: "-", fontWeight = FontWeight.Bold)
                                    Text("Pengirim: ${s.pengirim ?: "-"}", style = MaterialTheme.typography.bodySmall)
                                    Text("No: ${s.nomorSurat ?: "-"} | ${s.tanggalDiterima ?: "-"}", style = MaterialTheme.typography.labelSmall)
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    if (showDisposisiDialog && selectedSuratDetail != null) {
        var selectedUserId by remember { mutableIntStateOf(tujuanList.firstOrNull()?.id ?: 0) }
        var catatan by remember { mutableStateOf("") }

        AlertDialog(
            onDismissRequest = { showDisposisiDialog = false },
            title = { Text("Kirim Disposisi") },
            text = {
                Column(verticalArrangement = Arrangement.spacedBy(8.dp)) {
                    Text("Tujuan: ${tujuanList.find { it.id == selectedUserId }?.nama ?: "-"}")
                    OutlinedTextField(
                        value = catatan,
                        onValueChange = { catatan = it },
                        label = { Text("Catatan Disposisi") }
                    )
                }
            },
            confirmButton = {
                Button(onClick = {
                    scope.launch {
                        runCatching {
                            val res = app.apiService.kirimDisposisi(
                                KirimDisposisiRequest(selectedSuratDetail!!.surat.id, listOf(selectedUserId), catatan)
                            )
                            feedback = res.message
                            showDisposisiDialog = false
                            selectedSuratDetail = app.apiService.getSuratDetail(selectedSuratDetail!!.surat.id).data
                        }.onFailure { feedback = it.localizedMessage }
                    }
                }) { Text("Kirim") }
            },
            dismissButton = { TextButton(onClick = { showDisposisiDialog = false }) { Text("Batal") } }
        )
    }
}
