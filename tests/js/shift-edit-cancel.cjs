const assert = require("node:assert/strict");
const { readFileSync } = require("node:fs");
const { test } = require("node:test");
const { join } = require("node:path");
const { createContext, runInContext } = require("node:vm");
const { setImmediate } = require("node:timers/promises");

const asset = (name) => readFileSync(join(__dirname, "../../public/assets/js/shift", name), "utf8");

test("opening and cancelling a day dialog preserves points and resource classes", async () => {
    let options;
    const day = { target_date: { date: "2027-01-01 00:00:00" }, workday_flg: true, week_type_cd: 1 };
    const otherDay = { target_date: { date: "2027-01-02 00:00:00" }, workday_flg: true, week_type_cd: 1 };
    const resource = [
        { ...day, require_resource: 1, require_ability_pt: 100, input_ability_pt: 100 },
        { ...otherDay, require_resource: 1, require_ability_pt: 100, input_ability_pt: 150 },
    ];
    const context = createContext({
        ROOT: "/",
        Vue: { createApp: (value) => {
            options = value;
            return { component() {}, mount() {} };
        } },
        VueFlatpickr: {},
        axios: { post: async () => ({ data: { header: { result: true }, body: { staff_list: [] } } }) },
    });
    runInContext(asset("components.js"), context);
    runInContext(asset("add.js"), context);
    const cancel = runInContext("components.changeResourceModal.methods.onClickCancel", context);

    const editor = {
        ...options.data(),
        ...options.methods,
        isEdit: true,
        staffResource: [
            { ability_cd: 1, ability_pt: 100, shift: [day, otherDay] },
            { ability_cd: 1, ability_pt: 50, shift: [otherDay] },
        ],
        shiftResource: [{ ability_cd: 1, shift: resource }],
    };

    for (const cell of [day, otherDay, day]) {
        editor.onClickDayCell(cell);
        await setImmediate();
        assert.equal(editor.changeResourceModal.open, true);
        cancel.call({ modal: editor.changeResourceModal, visible: true });
        assert.equal(editor.changeResourceModal.open, false);
        assert.deepEqual(resource.map((row) => row.input_ability_pt), [100, 150]);
        assert.deepEqual(resource.map((row) => editor.getRscCssClassName(row)), ["full", "over"]);
    }
});
