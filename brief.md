## Brief
- nama
- nip
- bagian
- nomor perkara
- tujuan peminjaman
- waktu peminjaman
## Approval
- panmud hukum
- panitera
- ketua pengadilan`
## Flowchart
```mermaid
flowchart TD
    start([start])-->pengajuan[/Pengajuan/]
    endd([end])
    pengajuan-->approvalhukum[/Approval Hukum/]
    approvalhukum-->ifApproveHukum{Approve}
    ifApproveHukum-->endd
    ifApproveHukum-->approvalPanitera[/Approval Panitera/]
    approvalPanitera-->ifApprovePanitera{Approve}
    ifApprovePanitera-->approvalKetua[/Approval Ketua Pengadilan/]
    ifApprovePanitera-->endd
    approvalKetua-->ifApproveKetua{Approve}
    ifApproveKetua-->endd
    ifApproveKetua-->userPrint[/User print/]
    userPrint-->penyerahanForm[Menyerahkan form ke panmud hukum]
    penyerahanForm-->penyerahanBerkasPerkara[Menyerahkan berkas kepada peminjam]
    penyerahanBerkasPerkara-->endd
```
## ERD
```mermaid
erDiagram
    user {
        uuid id pk
        string name
        string password
    }

    division {
        uuid id pk
        string name
    }

    lending {
        uuid id pk
        uuid user_id fk
        uuid division_id fk
        string nomor_perkara
        string tujuan_peminjaman
        integer waktu_peminjaman
        datetime tanggal_peminjaman
        datetime tanggal_pengembalian
        timestamp created_at
        timestamp updated_at
    }

    roles {
        uuid id pk
        string name
    }

    workflow {
        uuid id pk
        string workflow_name
        string model_type
    }

    worfklow_transitions {
        uuid id pk
        integer idx
        uuid workflow_id fk
        uuid from_state_id fk
        uuid to_state_id fk
    }

    workflow_states {
        uuid id pk
        string state_name
        string state_label nullable
        string color nullable
        string button_color nullable
        string icon nullable
    }

    workflow_transition_roles {
        uuid id pk
        uuid workflow_transition_id fk
        uuid role_id fk
        timestamp created_at
        timestamp updated_at
    }

    workflow_histories {
        uuid id pk
        morphUuid model
        uuid workflow_id fk
        uuid state_id fk
        text notes
    }

    workflow }o--|| worfklow_transitions: ""
    worfklow_transitions ||--o{ workflow_states: ""
    worfklow_transitions }o--|| workflow_transition_roles: ""
    roles }o--|| workflow_transition_roles: ""
    workflow_states }o--|| workflow_histories: ""
    workflow }o--|| workflow_histories: ""
    %% workflow_histories }o--|| workflow_states: ""


    user ||--o{ lending : has
    division ||--o{ lending : has
```