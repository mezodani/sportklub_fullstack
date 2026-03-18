<script>
export default {
    data() {
        return {
            members: [],
            passes: []
        }
    },
    methods: {
        getMembers() {
            this.members = [];
            fetch('http://localhost:8000/api/members')
            .then(response => response.json())
            .then(data => {
                data.forEach(m => {
                    if(m.active == 1) {
                        this.members.push(m);
                    }
                });
            })
        },
        getPasses() {
            this.passes = [];
            fetch('http://localhost:8000/api/passes')
            .then(response=>response.json())
            .then(data => {
                data.forEach(p => {
                    this.passes.push(p)
                });
            })
        }
    },
    mounted() {
        this.getMembers();
        this.getPasses();
    }
}
</script>

<template>
    <div class="row">
        <div class="col-md-6">
            <h2>Members </h2>
            <div class="list-group">
                <div class="list-group-item" v-for="member in members">
                    Name: <strong>{{ member.name }}</strong> 
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <h2>Passes</h2>
            <div class="list-group">
                <div class="list-group-item" v-for="pass in passes">
                    Pass Name: <strong>{{ pass.name }}</strong>
                </div>
            </div>
        </div>
    </div>
</template>