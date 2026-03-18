<script>
export default {
    data() {
        return {
            newPurchase: {
                member_id: '',
                pass_id: '',
                purchase_date: '',
                expiry_date: ''
            },
            members: [],
            passes: [],
            purchases: []
        }
    },
    methods: {
        getMembers() {
            this.members = [];
            fetch('http://localhost:8000/api/members')
                .then(response => response.json())
                .then(data => {
                    data.forEach(m => {
                        if (m.active == 1) {
                            this.members.push(m);
                        }
                    });
                })
        },
        getPasses() {
            this.passes = [];
            fetch('http://localhost:8000/api/passes')
                .then(response => response.json())
                .then(data => {
                    data.forEach(p => {
                        this.passes.push(p)
                    });
                })
        },
        postPurchase() {
            fetch('http://localhost:8000/api/purchases', {
                method: "POST",
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(this.newPurchase)
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message)
                this.getMembers();
                this.getPasses();
            })
        },
        getPurchases() {
            this.purchases = [];
            fetch('http://localhost:8000/api/purchases')
            .then(response => response.json())
            .then(data => {
                data.forEach(p => {
                    this.purchases.push(p);
                });
            })
        },
        deletePurchase(id) {
            fetch(`http://localhost:8000/api/purchases/${id}`, {
                method: "DELETE", 
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                this.getMembers();
                this.getPurchases();
                this.getPasses();
            })
        }
    },
    mounted() {
        this.getMembers();
        this.getPasses();
        this.getPurchases();
    }
}
</script>

<template>
    <div class="row">
        <div class="col-md-6">
            <form>
                <div class="mb-3">
                    <label for="member" class="form-label">Member</label>
                    <select id="member" class="form-select" size="10" v-model="newPurchase.member_id">
                        <option v-for="member in members" :key="member.id" :value="member.id">{{ member.name }}</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="pass" class="form-label">Pass</label>
                    <select id="pass" class="form-select" size="10" v-model="newPurchase.pass_id">
                        <option v-for="pass in passes" :key="pass.id" :value="pass.id">{{ pass.name }}</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="purchase_date" class="form-label">Purchase date</label>
                    <input type="date" class="form-control" id="purchase_date" v-model="newPurchase.purchase_date">
                </div>
                <div class="mb-3">
                    <label for="expiry_date" class="form-label">Expiry date</label>
                    <input type="date" class="form-control" id="expiry_date" v-model="newPurchase.expiry_date">
                </div>
                <input value="Submit" type="button" class="btn btn-primary" @click="postPurchase"
                    :disabled="newPurchase.member_id == '' || newPurchase.pass_id == '' || newPurchase.purchase_date == '' || newPurchase.expiry_date == ''">
            </form>
        </div>
        <div class="col-md-6">
            <div class="list-group">
                <div class="list-group-item" v-for="purchase in purchases" :key="purchase.id">
                    Member: <strong>{{ purchase.member.name }}</strong> Pass Type: <strong>{{ purchase.pass.name }}</strong>
                    <input type="button" value="Delete" class="btn btn-danger float-end" @click="deletePurchase(purchase.id)">
                </div>
            </div>
        </div>
    </div>
</template>