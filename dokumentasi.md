# Perencanaan
## A. Sequence Diagram
### 1. Peminjaman
```mermaid
sequenceDiagram
    actor User
    actor Panmud Hukum
    actor Panitera

    User->>Panmud Hukum: 1. Mengajukan peminjaman berkas perkara
    alt Pengajuan di tolak
        Panmud Hukum->> User: 2.1. Mengirim notifikasi penolakan
    else
        Panmud Hukum->>Panitera: 2.2. Melanjutkan ke approval berikutnya
        alt Pengajuan di tolak
            Panitera->>User: 3.1. Mengirim notifikasi penolakan
        else
            Panitera->>User: 3.2. Mengirim notifikasi approval
            User->>Panmud Hukum: 4. Melakukan pengambilan berkas
            Panmud Hukum->>User: 5. Memberikan berkasi yang di minta
        end
    end
```
### 2. Pengembalian
```mermaid
sequenceDiagram
    actor User
    actor Panmud Hukum

    User->>Panmud Hukum: 1. Mengembalikan berkas
```
## B. Entity Relation Diagram (ERD)
### 1. Accounts
```mermaid
erDiagram
    users {
        uuid id pk
        uuid person_id fk
        string name
        string email uk
        datetime email_verified_at
        string password
        string remember_token
        datetime created_at
        datetime updated_at
    }

    personal_access_tokens {
        integer id pk
        morphs tokenable
        string name
        string token unique
        text abilities nullable
        datetime last_used_at nullable
        datetime expires_at nullable
        datetime created_at
        datetime updated_at
    }

    password_reset_tokens {
        string email pk
        string token
        timestamp created_at
    }

    sessions {
        string id pk
        uuid user_id fk
        string ip_address
        text user_agent
        longtext payload
        integer last_activity
    }

    users }o--|| personal_access_tokens: ""
    users }o--|| password_reset_tokens: "email"
    users }o--|| sessions: ""
```
### 2. Hak Akses
```mermaid
erDiagram
    permissions {
        uuid id pk
        string name
        string guard_name
        datetime created_at
        datetime updated_at
        name guard_name uk
    }

    roles {
        uuid id pk
        string name
        string guard_name
        datetime created_at
        datetime updated_at
        name guard_name uk
    }

    role_has_permissions {
        varchar permission_id pk
        varchar role_id pk
    }

    model_has_roles {
        varchar role_id pk
        varchar model_type pk
        varchar model_id pk
    }

    model_has_permissions {
        varchar permission_id pk
        varchar model_type pk
        integer model_id pk
    }

    permissions }o--|| model_has_permissions: ""
    permissions }o--|| role_has_permissions: ""

    roles }o--|| model_has_roles: ""
    roles }o--|| role_has_permissions: ""
```
### 3. Human Resource
```mermaid
erDiagram
    divisions {
        uuid id pk
        string name
        datetime created_at
        datetime updated_at
    }

    people {
        uuid id pk
        string name
        string gender
        string birth_place
        string birth_date
        string address
        datetime created_at
        datetime updated_at
    }

    employees {
        uuid id pk
        string employee_number
        string employee_number_type
        uuid person_id fk
        uuid division_id fk
        string position
        datetime created_at
        datetime updated_at
    }

    people }o--|| employees: ""
    people |o--|| users: ""
    divisions |o--o| employees: ""
```
### 4. Lending
```mermaid
erDiagram
    lendings {
        uuid id pk
        uuid user_id fk
        uuid division_id fk
        string nomor_perkara
        string tujuan_peminjaman
        integer durasi_peminjaman
        datetime tanggal_peminjaman
        datetime tanggal_pengembalian
        uuid created_by fk
        datetime created_at
        datetime updated_at
    }

    users |o--|| lendings: ""
    users }o--o| lendings: "created by"
    divisions |o--o| lendings: ""
```
### 5. Workflow
```mermaid
erDiagram
    workflows {
        uuid id pk
        string workflow_name
        string model_type
    }

    workflow_states {
        uuid id pk
        string state_name
        string state_label
        string color
        string button_color
        string icon
        datetime created_at
        datetime updated_at
    }

    workflow_transitions {
        uuid id pk
        integer idx
        uuid workflow_id fk
        uuid from_state_id fk
        uuid to_state_id fk
    }

    workflow_transition_permissions {
        uuid id pk
        uuid workflow_transition_id fk
        uuid permission_id fk
        datetime created_at
        datetime updated_at
    }

    workflow_histories {
        uuid id pk
        uuid model_id
        string model_type
        uuid workflow_id fk
        uuid state_id fk
        datetime created_at
        datetime updated_at
    }

    workflows }|--|| workflow_transitions: ""
    workflow_transitions |o--o{ workflow_states: "from state"
    workflow_transitions ||--o{ workflow_states: "to state"
    workflow_transitions }o--|| workflow_transition_permissions: ""
    permissions }o--|| workflow_transition_permissions: ""

    workflows }o--|| workflow_histories: ""
    workflow_states }o--|| workflow_histories: ""
```
## C. Available Action
| | | Super Admin | User | Panmud Hukum | Panitera | Ketua/Wakil Ketua |
|-|-|-|-|-|-|-|
| Division | Create | &check; | &cross; | &cross; | &cross; | &cross; |
| | Read | &check; | &cross; | &cross; | &cross; | &cross; |
| | Update | &check; | &cross; | &cross; | &cross; | &cross; |
| | Delete | &check; | &cross; | &cross; | &cross; | &cross; |
| Person | Create | &check; | &cross; | &cross; | &cross; | &cross; |
| | Read | &check; | &cross; | &cross; | &cross; | &cross; |
| | Update | &check; | &cross; | &cross; | &cross; | &cross; |
| | Delete | &check; | &cross; | &cross; | &cross; | &cross; |
| Employee | Create | &check; | &cross; | &cross; | &cross; | &cross; |
| | Read | &check; | &cross; | &cross; | &cross; | &cross; |
| | Update | &check; | &cross; | &cross; | &cross; | &cross; |
| | Delete | &check; | &cross; | &cross; | &cross; | &cross; |
| User | Create | &check; | &cross; | &cross; | &cross; | &cross; |
| | Read | &check; | &cross; | &cross; | &cross; | &cross; |
| | Update | &check; | &cross; | &cross; | &cross; | &cross; |
| | Delete | &check; | &cross; | &cross; | &cross; | &cross; |
| Workflow | Create | &check; | &cross; | &cross; | &cross; | &cross; |
| | Read | &check; | &cross; | &cross; | &cross; | &cross; |
| | Update | &check; | &cross; | &cross; | &cross; | &cross; |
| | Delete | &check; | &cross; | &cross; | &cross; | &cross; |
| Workflow States | Create | &check; | &cross; | &cross; | &cross; | &cross; |
| | Read | &check; | &cross; | &cross; | &cross; | &cross; |
| | Update | &check; | &cross; | &cross; | &cross; | &cross; |
| | Delete | &check; | &cross; | &cross; | &cross; | &cross; |
| Roles | Create | &check; | &cross; | &cross; | &cross; | &cross; |
| | Read | &check; | &cross; | &cross; | &cross; | &cross; |
| | Update | &check; | &cross; | &cross; | &cross; | &cross; |
| | Delete | &check; | &cross; | &cross; | &cross; | &cross; |
| Lending | Create | &check; | &check; | &check; (untuk diri sendiri) | &cross; | &cross; |
| | Read | &check; | &check; (milik sendiri) | &check; | &cross; | &cross; |
| | Update | &check; | &check; (milik sendiri) | &check; (milik sendiri) | &cross; | &cross; |
| | Delete | &check; | &check; (milik sendiri) | &check; (milik sendiri) | &cross; | &cross; |
| | Update Workflow | &check; | &cross; | &check;* | &check;* | &check;* |

\* \) selain data milik sendiri
## D. Features
### 1. Lending
#### a. Flowchart
##### i. Create
```mermaid
flowchart TD
    start([start])
    ended([end])

    fillForm[/nomor_perkara, tujuan_peminjaman, durasi_peminjaman, tanggal_peminjaman, tanggal_pengembalian/]
    validateFormNomorPerkara{berkas sedang di pinjam?}
    errorBerkasSedangDipinjam@{ shape: curv-trap, label: "exception: Berkas sedang di pinjam" }

    validateTanggalPengembalian{tanggal_pengembalian < tanggal_peminjaman}
    errorTanggalPengembalian@{ shape: curv-trap, label: "exception: Tanggal pengembalian harus lebih dari tanggal peminjaman" }


    storeData@{ shape: bow-rect, label: "save data" }

    start--"mengisi form"-->fillForm
    fillForm-->validateTanggalPengembalian
    validateTanggalPengembalian--FALSE-->errorTanggalPengembalian
    errorTanggalPengembalian-->ended
    validateTanggalPengembalian--TRUE-->validateFormNomorPerkara
    validateFormNomorPerkara--FALSE-->errorBerkasSedangDipinjam
    errorBerkasSedangDipinjam-->ended
    validateFormNomorPerkara--TRUE-->storeData
    storeData-->ended
```
##### ii. Update
##### iii. Update Workflow
```mermaid
flowchart TD
    start([start])
    ended([end])
    doApproval[/approval/]
    ifApprovalHukum{approval=='approved_by_panmud_hukum'}
    checkPermissionHukum{"'approval_by_panmud_hukum' in permissions"}
    ifApprovalPanitera{approval=='approved_by_panitera'}
    checkPermissionPanitera{"'approval_by_panitera' in permissions"}
    ifApprovalKetua{approval=='approved_by_ketua'}
    checkPermissionKetua{"'approval_by_ketua' in permissions"}
    errorUnauthorized@{ shape: curv-trap, "exception: unauthorized"}
    storeData@{ shape: bow-rect, label: "save data" }

    start-->doApproval

    doApproval-->ifApprovalHukum
    
    ifApprovalHukum--FALSE-->ifApprovalPanitera
    ifApprovalHukum--TRUE-->checkPermissionHukum
    checkPermissionHukum--FALSE-->errorUnauthorized
    checkPermissionHukum--TRUE-->storeData
    
    ifApprovalPanitera--FALSE-->ifApprovalKetua
    ifApprovalPanitera--TRUE-->checkPermissionPanitera
    checkPermissionPanitera--FALSE-->errorUnauthorized
    checkPermissionPanitera--TRUE-->storeData

    ifApprovalKetua--FALSE-->errorUnauthorized
    checkPermissionKetua--FALSE-->errorUnauthorized
    checkPermissionKetua--TRUE-->storeData

    storeData-->ended
    errorUnauthorized-->ended
```
### 2. Division
#### a. Flowchart
##### i. Create
```mermaid
flowchart TD
    start([start])
    ended([end])

    fillForm[/name/]
    validateForm{"!isEmpty(name)"}
    errorEmptyName@{ shape: curv-trap, label: "exception: Name field is required" }
    storeData@{ shape: bow-rect, label: "save data" }

    start--"mengisi form"-->fillForm
    fillForm-->validateForm
    validateForm--TRUE-->storeData
    validateForm--FALSE-->errorEmptyName

    errorEmptyName-->ended
    storeData-->ended

```
#### ii. Update
```mermaid
flowchart TD
    start([start])
    ended([end])

    setParamId[/id/]
    validateParam{id is existed in DB}
    fillForm[/name/]
    validateForm{"!isEmpty(name)"}
    errorInvalidParameter@{ shape: curv-trap, label: "exception: ID is not exist in DB"}
    errorEmptyName@{ shape: curv-trap, label: "exception: Name field is required" }
    storeData@{ shape: bow-rect, label: "save data" }

    start--"menentukan parameter"-->setParamId
    setParamId-->validateParam
    validateParam--"mengisi form (TRUE)"-->fillForm
    validateParam--FALSE-->errorInvalidParameter
    errorInvalidParameter-->ended
    fillForm-->validateForm
    validateForm--TRUE-->storeData
    validateForm--FALSE-->errorEmptyName

    errorEmptyName-->ended
    storeData-->ended
```
#### iii. Delete
```mermaid
flowchart TD
    start([start])
    ended([end])
    setParamId[/id/]
    validateParam{id is existed in DB}
    errorInvalidParameter@{ shape: curv-trap, label: "exception: ID is not exist in DB"}
    storeData@{ shape: bow-rect, label: "Data deleted" }

    start--"Menentukan parameter"-->setParamId
    setParamId-->validateParam
    validateParam--FALSE-->errorInvalidParameter
    errorInvalidParameter-->ended
    validateParam--TRUE-->storeData
    storeData-->ended
```